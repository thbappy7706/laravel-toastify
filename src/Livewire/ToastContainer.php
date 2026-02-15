<?php

namespace Toastify\Laravel\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class ToastContainer extends Component
{
    public array $toasts = [];
    public string $position = 'top-right';
    public string $transition = 'bounce';
    public bool $newestOnTop = true;
    public bool $rtl = false;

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

    #[On('toast:add')]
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

    #[On('toast:remove')]
    public function removeToast(string $id): void
    {
        $this->toasts = array_filter($this->toasts, fn($toast) => $toast['id'] !== $id);
        $this->toasts = array_values($this->toasts);
    }

    #[On('toast:clear')]
    public function clearAll(): void
    {
        $this->toasts = [];
    }

    public function render()
    {
        return view('toastify::livewire.container');
    }
}
