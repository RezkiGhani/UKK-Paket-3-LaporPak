<style>
    .overlay {
        position: fixed;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        background: rgba(17, 24, 39, 0.45);
        z-index: 9999;
        padding: 20px;
    }

    .overlay.show {
        display: flex;
    }

    .form-sort {
        display: flex;
        /* container jadi flex */
        justify-content: flex-end;
        /* tombol bergerak ke kanan */
    }

    .btn-overlay {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background-color: rgba(33, 40, 36, 1);
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-overlay:hover {
        background-color: rgba(33, 40, 36, 0.9);
    }

    .form-header p {
        color: white;
        font-size: 1.5rem;
        font-weight: 500;
    }

    .form-header {
        display: flex;
        width: 100%;
        justify-content: space-between;
    }

    .close {
        background: #f3f4f6;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
    }

    .form-daftar {
        width: 100%;
        max-width: 720px;
        max-height: 90vh;
        overflow-y: auto;
        display: flex;
        align-items: center;
        flex-direction: column;
        gap: 25px;
        background-color: rgba(33, 40, 36, 1);
        animation: fadeInScale 0.2s ease;
        padding: 32px;
        border-radius: 14px;
        box-shadow: 0 18px 32px rgba(0, 0, 0, 0.16);
    }

    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .form-daftar form {
        display: flex;
        flex-direction: column;
        gap: 40px;
    }

    

    .form-input {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 25px;
        width: 100%;
    }

    .form-daftar form input,
    .form-daftar form select {
        border: none;
        border-radius: 3px;
        padding: 12px 0 12px 20px;
        width: 100%;

    }

    .form-daftar form input::placeholder {
        font-size: 12px;
        font-weight: 200;
        color: black;
    }

    .form-daftar form input:focus,
    .form-daftar form select:focus {
        outline: 2px solid rgba(240, 231, 213, 0.5);
    }

    .btn-regis {
        padding: 15px 80px;
        background-color: #F0E7D5;
        border: none;
        border-radius: 3px;
        font-size: 1rem;
        font-weight: bold;
        align-self: center;

    }

    .btn-regis:hover {
        cursor: pointer;
        background-color: rgba(240, 231, 213, 0.87);
    }

    @media (max-width: 1100px) {
        .form-daftar {
            flex: 1 1 auto;
            min-width: auto;
            width: 100%;
        }
    }

    @media (max-width: 700px) {
        .form-sort {
            width: 100%;
            display: flex;
            justify-content: flex-start;
            margin-bottom: 12px;
        }

        .btn-overlay {
            width: 100%;
            justify-content: center;
            padding: 12px 0;
            font-size: 0.9rem;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-daftar {
            padding: 20px;
            border-radius: 12px;
        }
    }
</style>

<script>
    (function() {
        const overlay = document.getElementById("formOverlay");
        const openFormButton = document.getElementById("openForm");
        const closeButton = overlay ? overlay.querySelector(".close") : null;

        const openModal = () => overlay && overlay.classList.add("show");
        const closeModal = () => overlay && overlay.classList.remove("show");

        if (overlay && openFormButton && closeButton) {
            openFormButton.addEventListener("click", openModal);
            closeButton.addEventListener("click", closeModal);
            overlay.addEventListener("click", e => {
                if (e.target === overlay) closeModal();
            });
            document.addEventListener("keydown", e => {
                if (e.key === "Escape") closeModal();
            })
        }

    })();
</script>