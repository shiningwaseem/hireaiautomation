<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Indexer;
use App\Support\Media;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Generic CRUD driven by config/admin_resources.php
 */
class ResourceController extends Controller
{
    protected function cfg(string $resource): array
    {
        $cfg = config('admin_resources.'.$resource);
        abort_unless(is_array($cfg), 404);

        return $cfg;
    }

    public function index(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        $query = $cfg['model']::query();

        if ($term = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($cfg, $term) {
                foreach ($cfg['search'] ?? [] as $col) {
                    $w->orWhere($col, 'like', '%'.$term.'%');
                }
            });
        }
        [$col, $dir] = $cfg['order'] ?? ['id', 'desc'];
        $items = $query->orderBy($col, $dir)->orderByDesc('id')->paginate(25)->withQueryString();

        return view('admin.resource.index', compact('resource', 'cfg', 'items'));
    }

    public function create(string $resource)
    {
        $cfg = $this->cfg($resource);
        $item = new $cfg['model'];
        foreach ($cfg['fields'] as $name => $f) {
            if (array_key_exists('default', $f)) {
                $item->{$name} = $f['default'];
            }
        }

        return view('admin.resource.form', compact('resource', 'cfg', 'item'));
    }

    public function store(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        $item = new $cfg['model'];
        $item->fill($this->data($request, $cfg, $item))->save();
        $this->ping($cfg, $item);

        return redirect()->route('admin.r.edit', [$resource, $item->id])->with('ok', $cfg['singular'].' created.');
    }

    public function edit(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $item = $cfg['model']::findOrFail($id);

        return view('admin.resource.form', compact('resource', 'cfg', 'item'));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $item = $cfg['model']::findOrFail($id);
        $item->fill($this->data($request, $cfg, $item))->save();
        $this->ping($cfg, $item);

        return redirect()->route('admin.r.edit', [$resource, $item->id])->with('ok', 'Saved.');
    }

    public function destroy(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $item = $cfg['model']::findOrFail($id);
        foreach ($cfg['fields'] as $name => $f) {
            if ($f['type'] === 'image' && $item->{$name} && ! Str::startsWith($item->{$name}, ['http', '/'])) {
                Storage::disk('public')->delete($item->{$name});
            }
        }
        $item->delete();

        return redirect()->route('admin.r.index', $resource)->with('ok', $cfg['singular'].' deleted.');
    }

    /** Tell IndexNow about the published/updated URL (if auto-submit is on). */
    protected function ping(array $cfg, $item): void
    {
        $live = ($item->is_active ?? $item->is_published ?? false) && ! ($item->noindex ?? false);
        if ($live && ! empty($cfg['view_url']) && $item->slug) {
            Indexer::autoSubmit(url(str_replace('{slug}', $item->slug, $cfg['view_url'])));
        }
    }

    /** Validate + normalise input according to the field config. */
    protected function data(Request $request, array $cfg, $item): array
    {
        $rules = [];
        foreach ($cfg['fields'] as $name => $f) {
            $rules[$name] = match ($f['type']) {
                'image' => 'nullable|image|max:4096',
                'bool' => 'nullable',
                'number' => $f['rules'] ?? 'nullable|numeric',
                'slug' => 'nullable|string|max:200',
                'select' => 'nullable|string|max:100',
                'checklist' => 'nullable|array',
                default => $f['rules'] ?? 'nullable|string',
            };
        }
        $request->validate($rules);

        $table = $item->getTable();
        $out = [];
        foreach ($cfg['fields'] as $name => $f) {
            switch ($f['type']) {
                case 'bool':
                    $out[$name] = $request->boolean($name);
                    break;
                case 'number':
                    $out[$name] = $request->filled($name) ? $request->input($name) : ($f['default'] ?? null);
                    break;
                case 'lines':
                    $out[$name] = Settings::linesOf($request->input($name));
                    break;
                case 'checklist':
                    $allowed = ($f['options'] ?? null) === 'services'
                        ? \App\Models\Service::pluck('slug')->all()
                        : array_keys((array) ($f['options'] ?? []));
                    $out[$name] = array_values(array_intersect((array) $request->input($name, []), $allowed));
                    break;
                case 'image':
                    if ($request->hasFile($name)) {
                        $out[$name] = Media::store($request->file($name));
                    } elseif ($request->boolean($name.'_remove')) {
                        $out[$name] = null;
                    }
                    break;
                case 'slug':
                    $base = Str::slug($request->input($name) ?: $request->input($f['from'] ?? 'title'));
                    $base = $base ?: Str::lower(Str::random(6));
                    $slug = $base;
                    $i = 2;
                    while ($item->newQuery()->where('slug', $slug)->when($item->exists, fn ($q) => $q->whereKeyNot($item->getKey()))->exists()) {
                        $slug = $base.'-'.$i++;
                    }
                    $out[$name] = $slug;
                    break;
                case 'datetime':
                    $out[$name] = $request->filled($name) ? $request->input($name) : ($table === 'posts' ? now() : null);
                    break;
                default:
                    $out[$name] = $request->input($name);
            }
        }

        return $out;
    }
}
