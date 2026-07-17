<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Cart|null $cart
 */

$this->assign('title', 'My Cart');


/*
 * =========================================
 * GET CART ITEMS SAFELY
 * =========================================
 */
$cartItems = [];

if (
    $cart !== null &&
    !empty($cart->cart_items)
) {
    $cartItems = $cart->cart_items;
}
?>


<div class="container py-5">


    <!-- =========================================
         PAGE HEADER
    ========================================== -->
    <div class="row mb-4">

        <div class="col-12">

            <div
                class="
                    d-flex
                    flex-column
                    flex-md-row
                    justify-content-between
                    align-items-md-center
                    gap-3
                "
            >

                <div>

                    <h1 class="fw-bold mb-1">
                        My Cart
                    </h1>

                    <p class="text-muted mb-0">
                        Select the products you want to checkout.
                        Unselected products will remain in your cart.
                    </p>

                </div>


                <?= $this->Html->link(
                    '<i class="bi bi-arrow-left me-1"></i> Continue Shopping',
                    [
                        'controller' => 'Products',
                        'action' => 'index',
                    ],
                    [
                        'class' =>
                            'btn btn-outline-dark',

                        'escape' =>
                            false,
                    ]
                ) ?>

            </div>

        </div>

    </div>


    <?php if (empty($cartItems)): ?>


        <!-- =====================================
             EMPTY CART
        ====================================== -->
        <div class="row">

            <div class="col-12">

                <div
                    class="
                        card
                        border-0
                        shadow-sm
                        text-center
                        py-5
                    "
                >

                    <div class="card-body">

                        <div
                            class="mb-3"
                            style="font-size: 4rem;"
                        >
                            <i class="bi bi-cart-x"></i>
                        </div>


                        <h3 class="fw-bold">
                            Your Cart Is Empty
                        </h3>


                        <p class="text-muted mb-4">
                            Add some products from the store
                            to start shopping.
                        </p>


                        <?= $this->Html->link(
                            '<i class="bi bi-shop me-1"></i> Browse Store',
                            [
                                'controller' => 'Products',
                                'action' => 'index',
                            ],
                            [
                                'class' =>
                                    'btn btn-warning btn-lg',

                                'escape' =>
                                    false,
                            ]
                        ) ?>

                    </div>

                </div>

            </div>

        </div>


    <?php else: ?>


        <!-- =====================================
             CHECKOUT FORM
             
             IMPORTANT:
             This form is NOT wrapped around
             the cart item cards.
        ====================================== -->
        <?= $this->Form->create(
    null,
    [
        'url' => [
            'controller' => 'Cart',
            'action' => 'checkout',
        ],

        'id' => 'checkout-form',
    ]
) ?>

        <?= $this->Form->end() ?>


        <div class="row g-4">


            <!-- =================================
                 LEFT SIDE
            ================================== -->
            <div class="col-lg-8">


                <!-- SELECT ALL -->
                <div
                    class="
                        card
                        border-0
                        shadow-sm
                        mb-3
                    "
                >

                    <div class="card-body">

                        <div
                            class="
                                d-flex
                                justify-content-between
                                align-items-center
                            "
                        >

                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="select-all"
                                >

                                <label
                                    class="
                                        form-check-label
                                        fw-semibold
                                    "
                                    for="select-all"
                                >
                                    Select All Items
                                </label>

                            </div>


                            <span class="text-muted small">

                                <?= count($cartItems) ?>
                                item(s) in cart

                            </span>

                        </div>

                    </div>

                </div>


                <!-- =================================
                     CART ITEMS
                ================================== -->
                <?php foreach ($cartItems as $item): ?>


                    <?php
                    /*
                     * Skip broken product relation.
                     */
                    if (empty($item->product)) {
                        continue;
                    }


                    $product = $item->product;

                    $cartItemId =
                        (int)$item->cart_item_id;

                    $price =
                        (float)$product->price;

                    $quantity =
                        (int)$item->quantity;

                    $stock =
                        (int)$product->stock;

                    $itemTotal =
                        $price * $quantity;


                    /*
                     * Product image fallback.
                     */
                    $imageName =
                        !empty($product->image)

                            ? (string)$product->image

                            : 'product-placeholder.jpg';
                    ?>


                    <div
                        class="
                            card
                            border-0
                            shadow-sm
                            mb-3
                            cart-item-card
                        "
                        data-price="<?= h(
                            (string)$price
                        ) ?>"
                        data-quantity="<?= h(
                            (string)$quantity
                        ) ?>"
                    >

                        <div class="card-body">

                            <div
                                class="
                                    row
                                    align-items-center
                                    g-3
                                "
                            >


                                <!-- =====================
                                     CHECKBOX
                                ====================== -->
                                <div
                                    class="
                                        col-2
                                        col-md-1
                                        text-center
                                    "
                                >

                                    <input
                                        class="
                                            form-check-input
                                            cart-item-checkbox
                                        "
                                        type="checkbox"

                                        name="selected_items[]"

                                        value="<?= h(
                                            (string)$cartItemId
                                        ) ?>"

                                        form="checkout-form"

                                        aria-label="Select product for checkout"
                                    >

                                </div>


                                <!-- =====================
                                     PRODUCT IMAGE
                                ====================== -->
                                <div class="col-4 col-md-2">

                                    <?= $this->Html->image(
                                        'products/' . $imageName,
                                        [
                                            'class' =>
                                                'img-fluid rounded',

                                            'alt' =>
                                                (string)$product
                                                    ->product_name,

                                            'style' =>
                                                'width:100%;' .
                                                'height:110px;' .
                                                'object-fit:cover;',
                                        ]
                                    ) ?>

                                </div>


                                <!-- =====================
                                     PRODUCT INFO
                                ====================== -->
                                <div class="col-6 col-md-4">

                                    <h5 class="fw-bold mb-1">

                                        <?= h(
                                            $product->product_name
                                        ) ?>

                                    </h5>


                                    <?php if (
                                        !empty($product->category)
                                    ): ?>

                                        <small class="text-muted">

                                            <?= h(
                                                $product
                                                    ->category
                                                    ->category_name
                                            ) ?>

                                        </small>

                                    <?php endif; ?>


                                    <div class="mt-2">

                                        <span
                                            class="
                                                fw-bold
                                                text-danger
                                            "
                                        >

                                            RM <?= number_format(
                                                $price,
                                                2
                                            ) ?>

                                        </span>

                                    </div>

                                </div>


                                <!-- =====================
                                     QUANTITY
                                ====================== -->
                                <div class="col-7 col-md-3">

                                    <label
                                        class="
                                            form-label
                                            small
                                            text-muted
                                        "
                                    >
                                        Quantity
                                    </label>


                                    <div class="input-group">

                                        <input
                                            type="number"

                                            class="
                                                form-control
                                                cart-quantity-input
                                            "

                                            value="<?= h(
                                                (string)$quantity
                                            ) ?>"

                                            min="1"

                                            max="<?= h(
                                                (string)$stock
                                            ) ?>"

                                            data-item-id="<?= h(
                                                (string)$cartItemId
                                            ) ?>"
                                        >


                                        <button
                                            type="button"

                                            class="
                                                btn
                                                btn-outline-dark
                                                update-quantity-btn
                                            "

                                            data-item-id="<?= h(
                                                (string)$cartItemId
                                            ) ?>"
                                        >
                                            Update
                                        </button>

                                    </div>


                                    <small class="text-muted">

                                        Stock:
                                        <?= h(
                                            (string)$stock
                                        ) ?>

                                    </small>

                                </div>


                                <!-- =====================
                                     SUBTOTAL + REMOVE
                                ====================== -->
                                <div
                                    class="
                                        col-5
                                        col-md-2
                                        text-end
                                    "
                                >

                                    <div
                                        class="
                                            fw-bold
                                            mb-2
                                            item-subtotal
                                        "
                                    >

                                        RM <?= number_format(
                                            $itemTotal,
                                            2
                                        ) ?>

                                    </div>


                                    <?= $this->Form->postLink(
                                        '<i class="bi bi-trash"></i>',
                                        [
                                            'controller' => 'Cart',
                                            'action' => 'remove',
                                            $cartItemId,
                                        ],
                                        [
                                            'escape' => false,

                                            'class' =>
                                                'btn btn-sm ' .
                                                'btn-outline-danger',

                                            'confirm' =>
                                                'Remove this product ' .
                                                'from your cart?',
                                        ]
                                    ) ?>

                                </div>

                            </div>

                        </div>

                    </div>


                <?php endforeach; ?>

            </div>


            <!-- =================================
                 RIGHT SIDE SUMMARY
            ================================== -->
            <div class="col-lg-4">

                <div
                    class="
                        card
                        border-0
                        shadow-sm
                        position-sticky
                    "
                    style="top: 100px;"
                >

                    <div class="card-body p-4">


                        <h4 class="fw-bold mb-4">
                            Checkout Summary
                        </h4>


                        <!-- SELECTED ITEMS -->
                        <div
                            class="
                                d-flex
                                justify-content-between
                                mb-3
                            "
                        >

                            <span class="text-muted">
                                Selected Items
                            </span>

                            <span
                                class="fw-semibold"
                                id="selected-count"
                            >
                                0
                            </span>

                        </div>


                        <!-- SELECTED QUANTITY -->
                        <div
                            class="
                                d-flex
                                justify-content-between
                                mb-3
                            "
                        >

                            <span class="text-muted">
                                Selected Quantity
                            </span>

                            <span
                                class="fw-semibold"
                                id="selected-quantity"
                            >
                                0
                            </span>

                        </div>


                        <hr>


                        <!-- TOTAL -->
                        <div
                            class="
                                d-flex
                                justify-content-between
                                align-items-center
                                mb-4
                            "
                        >

                            <span class="fw-bold fs-5">
                                Total
                            </span>

                            <span
                                class="
                                    fw-bold
                                    fs-4
                                    text-danger
                                "
                                id="selected-total"
                            >
                                RM 0.00
                            </span>

                        </div>


                        <!-- CHECKOUT BUTTON -->
                        <button
                            type="submit"

                            form="checkout-form"

                            class="
                                btn
                                btn-warning
                                btn-lg
                                w-100
                            "

                            id="checkout-button"

                            disabled
                        >

                            <i
                                class="
                                    bi
                                    bi-credit-card
                                    me-1
                                "
                            ></i>

                            Proceed To Checkout

                        </button>


                        <p
                            class="
                                text-muted
                                small
                                text-center
                                mt-3
                                mb-0
                            "
                        >
                            Only selected products will proceed
                            to checkout.
                        </p>

                    </div>

                </div>


                <!-- =================================
                     CLEAR CART
                ================================== -->
                <div class="mt-3">

                    <?= $this->Form->postLink(
                        '<i class="bi bi-trash3 me-1"></i> Clear Entire Cart',
                        [
                            'controller' => 'Cart',
                            'action' => 'clear',
                        ],
                        [
                            'class' =>
                                'btn btn-outline-danger w-100',

                            'escape' =>
                                false,

                            'confirm' =>
                                'Are you sure you want to ' .
                                'remove all products from your cart?',
                        ]
                    ) ?>

                </div>

            </div>

        </div>


    <?php endif; ?>

</div>


<?php if (!empty($cartItems)): ?>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
         * =========================================
         * ELEMENTS
         * =========================================
         */
        const selectAll =
            document.getElementById(
                'select-all'
            );

        const checkboxes =
            document.querySelectorAll(
                '.cart-item-checkbox'
            );

        const selectedCount =
            document.getElementById(
                'selected-count'
            );

        const selectedQuantity =
            document.getElementById(
                'selected-quantity'
            );

        const selectedTotal =
            document.getElementById(
                'selected-total'
            );

        const checkoutButton =
            document.getElementById(
                'checkout-button'
            );


        /*
         * =========================================
         * UPDATE SUMMARY
         * =========================================
         */
        function updateSummary() {

            let count = 0;
            let totalQuantity = 0;
            let totalPrice = 0;


            checkboxes.forEach(
                function (checkbox) {

                    if (!checkbox.checked) {
                        return;
                    }


                    const card =
                        checkbox.closest(
                            '.cart-item-card'
                        );


                    if (!card) {
                        return;
                    }


                    const price =
                        parseFloat(
                            card.dataset.price || '0'
                        );


                    const quantity =
                        parseInt(
                            card.dataset.quantity || '0',
                            10
                        );


                    count++;

                    totalQuantity += quantity;

                    totalPrice +=
                        price * quantity;
                }
            );


            selectedCount.textContent =
                count;

            selectedQuantity.textContent =
                totalQuantity;

            selectedTotal.textContent =
                'RM ' +
                totalPrice.toFixed(2);


            checkoutButton.disabled =
                count === 0;


            /*
             * Select All state.
             */
            if (
                selectAll &&
                checkboxes.length > 0
            ) {
                const checkedCount =
                    document.querySelectorAll(
                        '.cart-item-checkbox:checked'
                    ).length;


                selectAll.checked =
                    checkedCount ===
                    checkboxes.length;


                selectAll.indeterminate =
                    checkedCount > 0 &&
                    checkedCount <
                    checkboxes.length;
            }
        }


        /*
         * =========================================
         * SELECT ALL
         * =========================================
         */
        if (selectAll) {

            selectAll.addEventListener(
                'change',
                function () {

                    checkboxes.forEach(
                        function (checkbox) {

                            checkbox.checked =
                                selectAll.checked;
                        }
                    );

                    updateSummary();
                }
            );
        }


        /*
         * =========================================
         * INDIVIDUAL CHECKBOX
         * =========================================
         */
        checkboxes.forEach(
            function (checkbox) {

                checkbox.addEventListener(
                    'change',
                    updateSummary
                );
            }
        );


        /*
         * =========================================
         * QUANTITY UPDATE
         * =========================================
         */
        const updateButtons =
            document.querySelectorAll(
                '.update-quantity-btn'
            );


        updateButtons.forEach(
            function (button) {

                button.addEventListener(
                    'click',
                    function () {

                        const itemId =
                            button.dataset.itemId;


                        const input =
                            document.querySelector(
                                '.cart-quantity-input' +
                                '[data-item-id="' +
                                itemId +
                                '"]'
                            );


                        if (!input) {
                            return;
                        }


                        const quantity =
                            parseInt(
                                input.value,
                                10
                            );


                        const min =
                            parseInt(
                                input.min || '1',
                                10
                            );


                        const max =
                            parseInt(
                                input.max || '999999',
                                10
                            );


                        if (
                            Number.isNaN(quantity) ||
                            quantity < min ||
                            quantity > max
                        ) {
                            alert(
                                'Please enter a valid ' +
                                'quantity between ' +
                                min +
                                ' and ' +
                                max +
                                '.'
                            );

                            return;
                        }


                        /*
                         * Create temporary POST form.
                         */
                        const form =
                            document.createElement(
                                'form'
                            );


                        form.method =
                            'POST';


                        form.action =
                            <?= json_encode(
                                $this->Url->build([
                                    'controller' =>
                                        'Cart',

                                    'action' =>
                                        'update',

                                    '__ITEM_ID__',
                                ])
                            ) ?>.replace(
                                '__ITEM_ID__',
                                itemId
                            );


                        /*
                         * CSRF token.
                         */
                        const csrfToken =
                            <?= json_encode(
                                $this->request
                                    ->getAttribute(
                                        'csrfToken'
                                    )
                            ) ?>;


                        if (csrfToken) {

                            const csrfInput =
                                document.createElement(
                                    'input'
                                );

                            csrfInput.type =
                                'hidden';

                            csrfInput.name =
                                '_csrfToken';

                            csrfInput.value =
                                csrfToken;

                            form.appendChild(
                                csrfInput
                            );
                        }


                        /*
                         * Quantity input.
                         */
                        const quantityInput =
                            document.createElement(
                                'input'
                            );

                        quantityInput.type =
                            'hidden';

                        quantityInput.name =
                            'quantity';

                        quantityInput.value =
                            quantity;

                        form.appendChild(
                            quantityInput
                        );


                        /*
                         * Submit.
                         */
                        document.body.appendChild(
                            form
                        );

                        form.submit();
                    }
                );
            }
        );


        /*
         * Initial summary.
         */
        updateSummary();
    }
);
</script>

<?php endif; ?>