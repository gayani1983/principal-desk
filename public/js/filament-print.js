// Listen for a custom browser event to trigger print (fallback)
window.addEventListener("filament:print-document", () => {
    setTimeout(() => window.print(), 0);
});

// If Livewire is present, listen for the Livewire-emitted event too
if (window.Livewire && typeof window.Livewire.on === "function") {
    window.Livewire.on("filament:print-document", () => {
        setTimeout(() => window.print(), 0);
    });
}
