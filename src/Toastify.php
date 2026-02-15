<?php

namespace Toastify\Laravel;

use Illuminate\Support\Facades\Session;

class Toastify
{
    protected array $toasts = [];

    public function success(string $message, array $options = []): self
    {
        return $this->add('success', $message, $options);
    }

    public function error(string $message, array $options = []): self
    {
        return $this->add('error', $message, $options);
    }

    public function warning(string $message, array $options = []): self
    {
        return $this->add('warning', $message, $options);
    }

    public function info(string $message, array $options = []): self
    {
        return $this->add('info', $message, $options);
    }

    public function default(string $message, array $options = []): self
    {
        return $this->add('default', $message, $options);
    }

    public function add(string $type, string $message, array $options = []): self
    {
        $toast = array_merge([
            'id' => uniqid('toast_', true),
            'type' => $type,
            'message' => $message,
            'autoClose' => config('toastify.autoClose', 5000),
            'position' => config('toastify.position', 'top-right'),
            'transition' => config('toastify.transition', 'bounce'),
            'hideProgressBar' => config('toastify.hideProgressBar', false),
            'closeButton' => config('toastify.closeButton', true),
            'pauseOnHover' => config('toastify.pauseOnHover', true),
            'pauseOnFocusLoss' => config('toastify.pauseOnFocusLoss', true),
            'draggable' => config('toastify.draggable', true),
            'rtl' => config('toastify.rtl', false),
        ], $options);

        $this->toasts[] = $toast;

        // Store in session for redirect scenarios
        Session::flash('toastify', $this->toasts);

        return $this;
    }

    public function getToasts(): array
    {
        return $this->toasts;
    }

    public function clear(): void
    {
        $this->toasts = [];
        Session::forget('toastify');
    }
}
