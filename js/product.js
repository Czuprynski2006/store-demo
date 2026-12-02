const productForm = document.getElementById('productForm');

if (productForm) {
    const quantityInput = document.getElementById('productQuantity');
    if (quantityInput) {
        document.getElementById('decreaseProductQuantity').addEventListener('click', () => quantityInput.stepDown());
        document.getElementById('increaseProductQuantity').addEventListener('click', () => quantityInput.stepUp());
    }

    productForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const quantity = Number(productForm.elements.quantity.value);
        const size = productForm.querySelector('input[name="size"]:checked');
        const message = document.getElementById('productAddMessage');

        if (!productForm.reportValidity() || !Number.isInteger(quantity) || quantity < 1) {
            return;
        }

        if (!window.cart) {
            message.textContent = 'Nie udało się dodać produktu do koszyka. Odśwież stronę i spróbuj ponownie.';
            return;
        }

        window.cart.addProduct({
            id: Number(productForm.dataset.id),
            name: productForm.dataset.name,
            price: Number(productForm.dataset.price),
            image_url: productForm.dataset.image,
            quantity: quantity,
            size: size ? size.value : null
        });
        message.textContent = 'Produkt dodany do koszyka.';
    });
}
