<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'icon',
        'color',
        'status',
        'parent_id',
        'head_id',
        'order',
        'created_by',
        'updated_by',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'status' => 'string',
        'order' => 'integer',
        'parent_id' => 'integer',
        'head_id' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    /**
     * Default attribute values
     */
    protected $attributes = [
        'status' => 'active',
        'icon' => 'fa-building',
        'color' => '#3498db',
        'order' => 0,
    ];

    /* =====================================================
     | RELATIONSHIPS
     ===================================================== */

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function employees()
    {
        return $this->hasMany(User::class);
    }

    public function children()
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    public function head()
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /* =====================================================
     | SCOPES
     ===================================================== */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopePlanned($query)
    {
        return $query->where('status', 'planned');
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    /* =====================================================
     | ACCESSORS
     ===================================================== */

    public function getHierarchyPathAttribute()
    {
        $path = [];
        $current = $this;

        while ($current) {
            $path[] = $current->name;
            $current = $current->parent;
        }

        return implode(' → ', array_reverse($path));
    }

    public function getStatusColorAttribute()
    {
        return [
            'active' => 'success',
            'inactive' => 'secondary',
            'planned' => 'info',
        ][$this->status] ?? 'secondary';
    }

    public function getIconHtmlAttribute()
    {
        return "<i class='fas {$this->icon}' style='color: {$this->color}'></i>";
    }

    /* =====================================================
     | HELPERS
     ===================================================== */

    public function hasChildren()
    {
        return $this->children()->exists();
    }

    public function hasEmployees()
    {
        return $this->employees()->exists();
    }

    public function canBeDeleted()
    {
        return !$this->hasChildren() && !$this->hasEmployees();
    }

    /* =====================================================
     | MODEL EVENTS
     ===================================================== */

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($department) {
            if (empty($department->code)) {
                $department->code = self::generateDepartmentCode($department->name);
            }

            if (auth('admin')->check()) {
                $department->created_by = auth('admin')->id();
            }
        });

        static::updating(function ($department) {
            if (auth('admin')->check()) {
                $department->updated_by = auth('admin')->id();
            }
        });

        static::deleting(function ($department) {
            if ($department->isForceDeleting()) {

                if ($department->hasEmployees()) {
                    throw new \Exception(
                        'Cannot delete department with employees.'
                    );
                }

                if ($department->hasChildren()) {
                    throw new \Exception(
                        'Cannot delete department with child departments.'
                    );
                }
            }
        });
    }

    /* =====================================================
     | STATIC METHODS
     ===================================================== */

    public static function generateDepartmentCode($name)
    {
        $code = strtoupper(preg_replace('/[^A-Z]/', '', $name));

        if (strlen($code) < 2) {
            foreach (explode(' ', $name) as $word) {
                $code .= strtoupper(substr($word, 0, 1));
            }
        }

        $base = substr($code, 0, 5);
        $counter = 1;

        while (self::where('code', $code)->exists()) {
            $code = $base . $counter++;
        }

        return $code;
    }

    public static function getStatistics()
    {
        return [
            'total_departments' => self::count(),
            'active_departments' => self::active()->count(),
            'inactive_departments' => self::inactive()->count(),
            'planned_departments' => self::planned()->count(),
            'total_employees' => User::count(),
            'last_updated' => optional(self::latest('updated_at')->first())->updated_at?->diffForHumans() ?? 'Never',
        ];
    }

    public static function bulkUpdateStatus($ids, $status)
    {
        return self::whereIn('id', $ids)->update(['status' => $status]);
    }

    public static function bulkDelete($ids)
    {
        $deleted = 0;
        $errors = [];

        foreach ($ids as $id) {
            try {
                $dept = self::find($id);
                if ($dept && $dept->canBeDeleted()) {
                    $dept->delete();
                    $deleted++;
                } else {
                    $errors[] = "Department #{$id} cannot be deleted.";
                }
            } catch (\Exception $e) {
                $errors[] = $e->getMessage();
            }
        }

        return compact('deleted', 'errors');
    }
     /**
     * Get all descendant department IDs (recursive)
     */
    public function getAllDescendantIds()
    {
        $ids = [];

        foreach ($this->children as $child) {
            $ids[] = $child->id;

            // recursive call
            $ids = array_merge($ids, $child->getAllDescendantIds());
        }

        return $ids;
    }
}
