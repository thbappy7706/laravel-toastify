<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-8">Laravel Toastify Examples</h1>

    <div class="space-y-6">
        <!-- Example 1: Form with Success Toast -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Form with Success Toast</h2>
            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input 
                        type="text" 
                        wire:model="name" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input 
                        type="email" 
                        wire:model="email" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                
                <button 
                    type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded"
                >
                    Save Profile
                </button>
            </form>
        </div>

        <!-- Example 2: Toast Type Buttons -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Different Toast Types</h2>
            <div class="flex flex-wrap gap-3">
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'success', message: 'Success! Operation completed.' } })"
                    class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded"
                >
                    Success Toast
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'error', message: 'Error! Something went wrong.' } })"
                    class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded"
                >
                    Error Toast
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'warning', message: 'Warning! Please be careful.' } })"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded"
                >
                    Warning Toast
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'info', message: 'Info: Did you know?' } })"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded"
                >
                    Info Toast
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'default', message: 'Default toast message' } })"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded"
                >
                    Default Toast
                </button>
            </div>
        </div>

        <!-- Example 3: Different Positions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Different Positions</h2>
            <div class="grid grid-cols-3 gap-3">
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'info', message: 'Top Left!', position: 'top-left' } })"
                    class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded text-sm"
                >
                    Top Left
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'info', message: 'Top Center!', position: 'top-center' } })"
                    class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded text-sm"
                >
                    Top Center
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'info', message: 'Top Right!', position: 'top-right' } })"
                    class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded text-sm"
                >
                    Top Right
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'info', message: 'Bottom Left!', position: 'bottom-left' } })"
                    class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded text-sm"
                >
                    Bottom Left
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'info', message: 'Bottom Center!', position: 'bottom-center' } })"
                    class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded text-sm"
                >
                    Bottom Center
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'info', message: 'Bottom Right!', position: 'bottom-right' } })"
                    class="bg-purple-500 hover:bg-purple-600 text-white font-medium py-2 px-4 rounded text-sm"
                >
                    Bottom Right
                </button>
            </div>
        </div>

        <!-- Example 4: Different Animations -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Different Animations</h2>
            <div class="flex flex-wrap gap-3">
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'success', message: 'Bouncing!', transition: 'bounce' } })"
                    class="bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-4 rounded"
                >
                    Bounce
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'success', message: 'Sliding!', transition: 'slide' } })"
                    class="bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-4 rounded"
                >
                    Slide
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'success', message: 'Zooming!', transition: 'zoom' } })"
                    class="bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-4 rounded"
                >
                    Zoom
                </button>
                
                <button 
                    wire:click="$dispatch('toast:add', { toast: { type: 'success', message: 'Flipping!', transition: 'flip' } })"
                    class="bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-4 rounded"
                >
                    Flip
                </button>
            </div>
        </div>

        <!-- Example 5: Advanced Options -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Advanced Options</h2>
            <div class="flex flex-wrap gap-3">
                <button 
                    wire:click="copyToClipboard"
                    class="bg-teal-500 hover:bg-teal-600 text-white font-medium py-2 px-4 rounded"
                >
                    Quick Toast (1s)
                </button>
                
                <button 
                    wire:click="showImportantMessage"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 px-4 rounded"
                >
                    No Auto Close
                </button>
                
                <button 
                    wire:click="performBulkAction"
                    class="bg-pink-500 hover:bg-pink-600 text-white font-medium py-2 px-4 rounded"
                >
                    Multiple Toasts
                </button>
                
                <button 
                    wire:click="showTip"
                    class="bg-cyan-500 hover:bg-cyan-600 text-white font-medium py-2 px-4 rounded"
                >
                    Pro Tip
                </button>
                
                <button 
                    wire:click="clearAllToasts"
                    class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded"
                >
                    Clear All
                </button>
            </div>
        </div>

        <!-- Example 6: JavaScript Integration -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">JavaScript Integration</h2>
            <div class="flex flex-wrap gap-3">
                <button 
                    onclick="window.toastify.success('Success from JS!')"
                    class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded"
                >
                    JS Success
                </button>
                
                <button 
                    onclick="window.toastify.error('Error from JS!')"
                    class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded"
                >
                    JS Error
                </button>
                
                <button 
                    onclick="window.toastify.warning('Warning from JS!')"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded"
                >
                    JS Warning
                </button>
                
                <button 
                    onclick="window.toastify.info('Info from JS!')"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded"
                >
                    JS Info
                </button>
            </div>
        </div>
    </div>
</div>
