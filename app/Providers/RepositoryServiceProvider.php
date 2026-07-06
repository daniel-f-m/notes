<?php

namespace App\Providers;

use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use App\Repositories\EloquentPlayerNoteRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Interface to implementation bindings for the repository layer.
     *
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        PlayerNoteRepositoryInterface::class => EloquentPlayerNoteRepository::class,
    ];
}
