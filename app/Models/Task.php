<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema(
 *     schema="Task",
 *     type="object",
 *     required={"id", "title", "status", "priority"},
 *
 *     @OA\Property(property="id",               type="integer",  example=1),
 *     @OA\Property(property="title",            type="string",   example="Inspect fire extinguishers"),
 *     @OA\Property(property="description",      type="string",   nullable=true, example="Check all floor units"),
 *     @OA\Property(property="due_date",         type="string",   format="date", nullable=true, example="2025-12-31"),
 *
 *     @OA\Property(property="assigned_user",    type="integer",  nullable=true, example=3),
 *
 *     @OA\Property(
 *         property="priority",
 *         type="string",
 *         enum={"low", "medium", "high"},
 *         default="medium",
 *         example="high"
 *     ),
 *     @OA\Property(property="priority_label",   type="string",   example="High"),
 *
 *     @OA\Property(
 *         property="status",
 *         type="string",
 *         enum={"pending", "completed", "non_compliant"},
 *         default="pending",
 *         example="non_compliant"
 *     ),
 *     @OA\Property(property="status_label",     type="string",   example="Non Compliant"),
 *
 *     @OA\Property(property="corrective_action", type="string",  nullable=true, example="Replace unit on floor 2"),
 *
 *     @OA\Property(property="created_at",       type="string",   format="date-time", example="2025-01-15T10:30:00Z"),
 *     @OA\Property(property="updated_at",       type="string",   format="date-time", example="2025-06-01T08:00:00Z"),
 *     @OA\Property(property="deleted_at",       type="string",   format="date-time", nullable=true, example=null)
 * )
 */
class Task extends Model
{
    use SoftDeletes, HasFactory,LogsActivity;

    protected $fillable = [
        'title',
        'description',
        'due_date',
        'assigned_user',
        'priority',
        'status',
        'corrective_action'
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    protected $appends = [
        'status_label',
        'priority_label',
        'corrective_action_label'
    ];

    // Only log updates
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status']) 
            ->logOnlyDirty()     
            ->useLogName('task'); 
    }

    public function shouldLogEvent(string $eventName): bool
    {
        if ($eventName !== 'updated') {
            return false;
        }

        if (!$this->isDirty('status')) {
            return false;
        }

        return in_array($this->status, ['completed', 'non_compliant']);
    }

    public function scopeStatus($query, $status)
    {
        if (!$status) return $query;
        return $query->where('status', $status);
    }

    public function scopeAssignedUser($query, $userName)
    {
        if (!$userName) return $query;

        return $query->whereHas('assignedUser', function ($q) use ($userName) {
            $q->where('name', 'like', "%$userName%");
        });
    }

    public function scopeDue($query, $due)
    {
        if (!$due) return $query;

        if ($due === 'today') {
            return $query->whereDate('due_date', today());
        } elseif ($due === 'overdue') {
            return $query->whereDate('due_date', '<', today())
                         ->where('status', '!=', 'completed');
        }

        return $query;
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user');
    }

    public function getDueDateFormattedAttribute(): string
    {
        return $this->due_date ? $this->due_date->format('d/m/Y') : '-';
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Pending',
            'completed' => 'Completed',
            'non_compliant' => 'Non Compliant',
            default => ucfirst($this->status),
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return ucfirst($this->priority);
    }

    public function getCorrectiveActionLabelAttribute(): string
    {
        return $this->corrective_action ?: '-';
    }

    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = Str::title($value);
    }

    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = strtolower($value);
    }

    public function setPriorityAttribute($value)
    {
        $this->attributes['priority'] = strtolower($value);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date
            && $this->due_date->isPast()
            && $this->status !== 'completed';
    }
 
    public function getDueStatusAttribute(): string
    {
        if (!$this->due_date) return 'No due date';

        if ($this->status === 'completed') return 'Completed';

        if ($this->due_date->isToday()) return 'Due today';

        if ($this->due_date->isPast()) return 'Overdue';

        return 'Upcoming';
    }

    public function getDescriptionAttribute($value)
    {
        // Capitalize first letter of each sentence
        return preg_replace_callback('/([.!?]\s*|^)([a-z])/', function ($matches) {
            return $matches[1] . strtoupper($matches[2]);
        }, $value);
    }
    public function getCorrectiveActionAttribute($value)
    {
        // Capitalize first letter of each sentence
        return preg_replace_callback('/([.!?]\s*|^)([a-z])/', function ($matches) {
            return $matches[1] . strtoupper($matches[2]);
        }, $value);
    }
}