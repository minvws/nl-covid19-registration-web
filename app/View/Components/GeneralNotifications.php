<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\GeneralNotification;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class GeneralNotifications extends Component
{
    public Collection $notifications;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->notifications = GeneralNotification::current()->get();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Factory
     */
    public function render(): Factory|View
    {
        return view('components.general-notifications');
    }
}
