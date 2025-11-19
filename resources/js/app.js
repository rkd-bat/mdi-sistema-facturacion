import "./bootstrap";

// Delete Invoice and Item
document.addEventListener("DOMContentLoaded", () => {
    // Escuchar el evento de Livewire
    Livewire.on("confirmDeletion", (invoiceId) => {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
        }).then((result) => {
            if (result.isConfirmed) {
                // Llamar a Livewire para eliminar realmente si el usuario confirma
                Livewire.dispatch("confirm-Delete", invoiceId);

                Swal.fire({
                    title: "Deleted!",
                    text: "Your file has been deleted.",
                    icon: "success",
                });
            }
        });
    });
});

// Escuchar el evento "invoice-saved"
window.addEventListener("DOMContentLoaded", () => {
    window.addEventListener("invoice-saved", (event) => {
        Swal.fire({
            position: "center",
            icon: "success",
            title: "Your invoice has been saved",
            showConfirmButton: false,
            timer: 1500,
        });
    });
});

// Escuchar el evento "item-saved"
window.addEventListener("DOMContentLoaded", () => {
    window.addEventListener("item-saved", (event) => {
        Swal.fire({
            position: "center",
            icon: "success",
            title: "Your item has been saved",
            showConfirmButton: false,
            timer: 1500,
        });
    });
});
