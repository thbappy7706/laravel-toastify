<?php

namespace App\Livewire;

use Livewire\Component;

class ToastExample extends Component
{
    public $name = '';
    public $email = '';

    /**
     * Example 1: Success Toast on Form Submit
     */
    public function save()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
        ]);

        // Your save logic here

        $this->dispatch('toast:add', toast: [
            'type' => 'success',
            'message' => 'Profile saved successfully!',
        ]);

        $this->reset();
    }

    /**
     * Example 2: Error Toast with Custom Options
     */
    public function deleteItem($id)
    {
        // Simulate deletion error
        $this->dispatch('toast:add', toast: [
            'type' => 'error',
            'message' => 'Cannot delete this item!',
            'autoClose' => 5000,
            'position' => 'bottom-right',
        ]);
    }

    /**
     * Example 3: Info Toast with Slide Animation
     */
    public function showTip()
    {
        $this->dispatch('toast:add', toast: [
            'type' => 'info',
            'message' => 'Pro tip: You can drag toasts to dismiss them!',
            'transition' => 'slide',
            'autoClose' => 7000,
        ]);
    }

    /**
     * Example 4: Warning Toast
     */
    public function checkStock()
    {
        $this->dispatch('toast:add', toast: [
            'type' => 'warning',
            'message' => 'Only 3 items remaining in stock!',
            'position' => 'top-center',
        ]);
    }

    /**
     * Example 5: Multiple Toasts at Once
     */
    public function performBulkAction()
    {
        $this->dispatch('toast:add', toast: [
            'type' => 'success',
            'message' => 'Item 1 processed',
        ]);

        $this->dispatch('toast:add', toast: [
            'type' => 'success',
            'message' => 'Item 2 processed',
        ]);

        $this->dispatch('toast:add', toast: [
            'type' => 'info',
            'message' => 'All items processed successfully!',
            'autoClose' => 3000,
        ]);
    }

    /**
     * Example 6: Toast with No Auto Close
     */
    public function showImportantMessage()
    {
        $this->dispatch('toast:add', toast: [
            'type' => 'warning',
            'message' => 'Your session will expire in 5 minutes. Please save your work.',
            'autoClose' => false,
            'closeButton' => true,
        ]);
    }

    /**
     * Example 7: Quick Toast
     */
    public function copyToClipboard()
    {
        $this->dispatch('toast:add', toast: [
            'type' => 'success',
            'message' => 'Copied!',
            'autoClose' => 1000,
            'hideProgressBar' => true,
        ]);
    }

    /**
     * Example 8: Clear All Toasts
     */
    public function clearAllToasts()
    {
        $this->dispatch('toast:clear');
    }

    public function render()
    {
        return view('livewire.toast-example');
    }
}
