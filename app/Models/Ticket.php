<?php

namespace App\Models;

use App\QueryActions\BaseQueryAction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;


class Ticket extends Model
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'description', 'status'];

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    #[Scope]
    protected function defaultQueryAction(Builder $builder, BaseQueryAction $ticketsQueryAction): Builder{
        return $ticketsQueryAction->apply($builder);
    }

}
