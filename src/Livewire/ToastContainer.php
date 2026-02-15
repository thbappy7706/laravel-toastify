<?php

namespace Toastify\Laravel\Livewire;

use Livewire\Component;

class ToastContainer extends Component
{
    public array $toasts = [];
    public string $position = 'top-right';
    public string $transition = 'bounce';
    public bool $newestOnTop = true;
    public bool $rtl = false;

    // Ensure compatibility across Livewire v3 and v4 by also defining $listeners
    protected $listeners = [
        'toast:add' => 'addToast',
        'toast:remove' => 'removeToast',
        'toast:clear' => 'clearAll',
    ];

    public function mount(
        ?string $position = null,
        ?string $transition = null,
        ?bool $newestOnTop = null,
        ?bool $rtl = null
    ): void {
        $this->position = $position ?? config('toastify.position', 'top-right');
        $this->transition = $transition ?? config('toastify.transition', 'bounce');
        $this->newestOnTop = $newestOnTop ?? config('toastify.newestOnTop', true);
        $this->rtl = $rtl ?? config('toastify.rtl', false);

        // Load toasts from session (for redirects)
        if (session()->has('toastify')) {
            $this->toasts = session()->get('toastify', []);
            session()->forget('toastify');
        }
    }

    public function addToast(array $toast): void
    {
        $toast['id'] = $toast['id'] ?? uniqid('toast_', true);
        
        if ($this->newestOnTop) {
            array_unshift($this->toasts, $toast);
        } else {
            $this->toasts[] = $toast;
        }

        $this->dispatch('toast:added', id: $toast['id']);
    }

    public function removeToast(string $id): void
    {
        $this->toasts = array_filter($this->toasts, fn($toast) => $toast['id'] !== $id);
        $this->toasts = array_values($this->toasts);
    }

    public function clearAll(): void
    {
        $this->toasts = [];
    }

    public function render()
    {
        return view('toastify::livewire.container');
    }
}
