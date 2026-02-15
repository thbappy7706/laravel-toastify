// Laravel Toastify JavaScript
class ToastifyManager {
    constructor() {
        this.toasts = new Map();
        this.dragState = new Map();
        this.init();
    }

    init() {
        document.addEventListener('DOMContentLoaded', () => {
            this.setupGlobalListeners();
        });
    }

    setupGlobalListeners() {
        // Listen for window focus/blur for pauseOnFocusLoss
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.pauseAll();
            } else {
                this.resumeAll();
            }
        });
    }

    addToast(element, options = {}) {
        const id = element.dataset.toastId;
        if (!id) return;

        const toastData = {
            element,
            options: {
                autoClose: parseInt(options.autoClose) || 5000,
                pauseOnHover: options.pauseOnHover !== 'false',
                pauseOnFocusLoss: options.pauseOnFocusLoss !== 'false',
                draggable: options.draggable !== 'false',
                draggablePercent: parseInt(options.draggablePercent) || 80,
                onClose: options.onClose,
            },
            timers: {
                main: null,
                progress: null,
            },
            state: {
                isPaused: false,
                remainingTime: parseInt(options.autoClose) || 5000,
                startTime: null,
            },
        };

        this.toasts.set(id, toastData);
        this.setupToast(toastData);
        this.startTimer(toastData);
    }

    setupToast(toastData) {
        const { element, options } = toastData;

        // Setup close button
        const closeBtn = element.querySelector('.toastify-close-button');
        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.removeToast(element.dataset.toastId);
            });
        }

        // Setup hover pause
        if (options.pauseOnHover) {
            element.addEventListener('mouseenter', () => this.pause(toastData));
            element.addEventListener('mouseleave', () => this.resume(toastData));
        }

        // Setup draggable
        if (options.draggable) {
            this.setupDrag(toastData);
        }

        // Setup click to dismiss
        element.addEventListener('click', () => {
            if (!this.dragState.get(element.dataset.toastId)?.isDragging) {
                this.removeToast(element.dataset.toastId);
            }
        });
    }

    setupDrag(toastData) {
        const { element, options } = toastData;
        const id = element.dataset.toastId;
        
        let startX = 0;
        let currentX = 0;
        let isDragging = false;

        const dragState = {
            isDragging: false,
            startX: 0,
            currentX: 0,
        };

        this.dragState.set(id, dragState);

        const handleStart = (e) => {
            if (e.target.closest('.toastify-close-button')) return;
            
            isDragging = true;
            dragState.isDragging = true;
            startX = this.getPositionX(e);
            element.style.transition = 'none';
            this.pause(toastData);
        };

        const handleMove = (e) => {
            if (!isDragging) return;
            
            e.preventDefault();
            currentX = this.getPositionX(e) - startX;
            dragState.currentX = currentX;
            
            element.style.transform = `translateX(${currentX}px)`;
            element.style.opacity = 1 - Math.abs(currentX) / element.offsetWidth;
        };

        const handleEnd = () => {
            if (!isDragging) return;
            
            isDragging = false;
            element.style.transition = '';
            
            const threshold = element.offsetWidth * (options.draggablePercent / 100);
            
            if (Math.abs(currentX) > threshold) {
                // Dismiss toast
                const direction = currentX > 0 ? 1 : -1;
                element.style.transform = `translateX(${direction * element.offsetWidth * 1.5}px)`;
                element.style.opacity = '0';
                setTimeout(() => {
                    this.removeToast(id);
                }, 300);
            } else {
                // Reset position
                element.style.transform = '';
                element.style.opacity = '';
                this.resume(toastData);
            }
            
            setTimeout(() => {
                dragState.isDragging = false;
                dragState.currentX = 0;
            }, 100);
        };

        // Touch events
        element.addEventListener('touchstart', handleStart, { passive: true });
        element.addEventListener('touchmove', handleMove, { passive: false });
        element.addEventListener('touchend', handleEnd);

        // Mouse events
        element.addEventListener('mousedown', handleStart);
        document.addEventListener('mousemove', handleMove);
        document.addEventListener('mouseup', handleEnd);
    }

    getPositionX(e) {
        return e.type.includes('mouse') ? e.pageX : e.touches[0].pageX;
    }

    startTimer(toastData) {
        const { element, options, state, timers } = toastData;
        
        if (options.autoClose === false || options.autoClose === 0) {
            return;
        }

        state.startTime = Date.now();
        
        // Update progress bar
        const progressBar = element.querySelector('.toastify-progress-bar');
        if (progressBar) {
            progressBar.style.animationDuration = `${state.remainingTime}ms`;
            progressBar.classList.add('toastify-progress-bar--animated');
        }

        // Set timeout to remove toast
        timers.main = setTimeout(() => {
            this.removeToast(element.dataset.toastId);
        }, state.remainingTime);
    }

    pause(toastData) {
        if (toastData.state.isPaused) return;
        
        toastData.state.isPaused = true;
        const elapsed = Date.now() - toastData.state.startTime;
        toastData.state.remainingTime -= elapsed;
        
        // Clear timers
        clearTimeout(toastData.timers.main);
        
        // Pause progress bar
        const progressBar = toastData.element.querySelector('.toastify-progress-bar');
        if (progressBar) {
            progressBar.style.animationPlayState = 'paused';
        }
    }

    resume(toastData) {
        if (!toastData.state.isPaused) return;
        
        toastData.state.isPaused = false;
        
        // Resume progress bar
        const progressBar = toastData.element.querySelector('.toastify-progress-bar');
        if (progressBar) {
            progressBar.style.animationPlayState = 'running';
        }
        
        // Restart timer with remaining time
        this.startTimer(toastData);
    }

    pauseAll() {
        this.toasts.forEach((toastData) => {
            if (toastData.options.pauseOnFocusLoss) {
                this.pause(toastData);
            }
        });
    }

    resumeAll() {
        this.toasts.forEach((toastData) => {
            if (toastData.options.pauseOnFocusLoss) {
                this.resume(toastData);
            }
        });
    }

    removeToast(id) {
        const toastData = this.toasts.get(id);
        if (!toastData) return;

        const { element, timers, options } = toastData;
        
        // Clear timers
        clearTimeout(timers.main);
        
        // Add exit animation
        const position = element.closest('.toastify-container').dataset.position || 'top-right';
        const transition = element.dataset.transition || 'bounce';
        
        element.classList.remove('toastify-entering');
        element.classList.add('toastify-exiting');
        element.classList.add(`toastify-${transition}-exit--${position}`);
        
        // Remove element after animation
        setTimeout(() => {
            // Emit Livewire event to remove from state
            if (window.Livewire) {
                window.Livewire.dispatch('toast:remove', { id });
            }
            
            // Remove from DOM
            element.remove();
            
            // Cleanup
            this.toasts.delete(id);
            this.dragState.delete(id);
            
            // Call onClose callback
            if (options.onClose && typeof options.onClose === 'function') {
                options.onClose();
            }
        }, 400);
    }

    clear() {
        const ids = Array.from(this.toasts.keys());
        ids.forEach(id => this.removeToast(id));
    }
}

// Initialize global instance
window.toastifyManager = new ToastifyManager();

// Helper function to show toast programmatically
window.toastify = {
    success: (message, options = {}) => {
        window.Livewire.dispatch('toast:add', {
            toast: { type: 'success', message, ...options }
        });
    },
    error: (message, options = {}) => {
        window.Livewire.dispatch('toast:add', {
            toast: { type: 'error', message, ...options }
        });
    },
    warning: (message, options = {}) => {
        window.Livewire.dispatch('toast:add', {
            toast: { type: 'warning', message, ...options }
        });
    },
    info: (message, options = {}) => {
        window.Livewire.dispatch('toast:add', {
            toast: { type: 'info', message, ...options }
        });
    },
    default: (message, options = {}) => {
        window.Livewire.dispatch('toast:add', {
            toast: { type: 'default', message, ...options }
        });
    },
};

// Auto-initialize toasts when added to DOM
if (window.Livewire) {
    document.addEventListener('livewire:init', () => {
        Livewire.hook('morph.added', ({ el }) => {
            if (el.classList && el.classList.contains('toastify-toast')) {
                const options = {
                    autoClose: el.dataset.autoClose,
                    pauseOnHover: el.dataset.pauseOnHover,
                    pauseOnFocusLoss: el.dataset.pauseOnFocusLoss,
                    draggable: el.dataset.draggable,
                    draggablePercent: el.dataset.draggablePercent,
                };
                window.toastifyManager.addToast(el, options);
            }
        });
    });
}
