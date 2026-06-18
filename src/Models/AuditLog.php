<?php

namespace Crewkit\Models;

use Illuminate\Database\Eloquent\Model;

/** A record of something a user did, optionally against a team or a subject. */
class AuditLog extends Model
{
    protected $table = 'crewkit_audit_logs';

    protected $fillable = ['user_id', 'team_id', 'action', 'subject_type', 'subject_id', 'meta'];

    protected $casts = [
        'meta' => 'array',
    ];
}
