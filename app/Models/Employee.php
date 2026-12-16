<?php

namespace App\Models;

use App\Enums\OrganizationalUnitType;
use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'external_id',
    'full_name',
    'position',
    'organizational_unit_id',
    'extension_api',
    'extension_override',
    'direction_name',
    'dependency_name',
    'dependency_type',
    'active',
    'synced_at',
])]
class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dependency_type' => OrganizationalUnitType::class,
            'active' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<OrganizationalUnit, $this>
     */
    public function organizationalUnit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class);
    }

    public function displayExtension(): string
    {
        $extension = $this->extension_override ?? $this->extension_api;

        return $extension !== null && $extension !== '' ? $extension : 'Sin extensión';
    }

    /**
     * @param  Builder<Employee>  $query
     * @return Builder<Employee>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /**
     * @param  Builder<Employee>  $query
     * @return Builder<Employee>
     */
    #[Scope]
    protected function matching(Builder $query, string $term): Builder
    {
        $like = '%'.addcslashes($term, '%_\\').'%';

        return $query->where(function (Builder $query) use ($like): void {
            $query->where('full_name', 'like', $like)
                ->orWhere('position', 'like', $like)
                ->orWhereRaw('coalesce(extension_override, extension_api) like ?', [$like]);
        });
    }
}
