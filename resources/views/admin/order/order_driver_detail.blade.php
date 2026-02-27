@extends('layouts.app')
@section('title', 'Orders')
@section('style')
<style>
    .driver_sidebar {
        position: fixed;
        top: 0;
        right: -430px;
        width: 430px;
        height: 100%;
        background-color: #ffffff;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
        padding: 20px;
        transition: right 0.3s;
        z-index: 9999;
    }

    .driver_sidebar.open {
        right: 0;
    }

    .add_product_sidebar {
        position: fixed;
        top: 0;
        right: -430px;
        width: 430px;
        height: 100%;
        background-color: #ffffff;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.1);
        padding: 20px;
        transition: right 0.3s;
        overflow-y: scroll;
    }

    .add_product_sidebar.open {
        right: 0;
    }

    .close-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        /* background-color:; */
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        transition: background-color 0.3s;
    }

    .add_product_sidebar {
        display: none;
        /* Sidebar is hidden by default */
        position: fixed;
        right: 0;
        top: 0;
        width: 400px;
        height: 100%;
        background-color: #fff;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.5);
        overflow-y: auto;
        z-index: 1000;
    }

    .add_product_sidebar.open {
        display: block;
        /* Sidebar is visible when the "open" class is added */
    }


    .topping-option {
        cursor: pointer;
        padding: 10px;
        margin: 5px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
        display: flex;
        justify-content: space-between;
    }

    .topping-option.selected {
        background-color: #d4edda;
        border-color: #ED1F45;
    }

    .btn-add {
        background-color: #ED1F45;
        color: #ffffff;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        width: 100%;
        padding: 10px;
    }

</style>

@endsection

@section('content')
<div class="wrapper">
    <!-- Main content -->
    <div class="container-fluid">
        <section class="invoice">
            <div class="row justify-content-center invoice-info">
                <div class="col-md-12">
                    <div class="card shadow" style="height: 98vh;">
                        <div class="mt-2 ml-4">
                            {{-- <a href="{{ route('restaurant.cancel_orders', ['id' => $order->id]) }}"
                            class="px-5 py-3"
                            style="border: 1px solid #ED1F45;font-size: 16px;font-weight: bold; border-radius: 5px;background-color: #ED1F45;color: white;">
                            Cancel order
                            </a> --}}
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-md-5 pt-3">

                                    <div>
                                        <h3><a href="{{ route('admin.driver.show', $driver->id) }}" style="color: #B8870D">
                                                {{ $driver->user->first_name . ' ' . $driver->user->last_name }}
                                            </a></h3>
                                        <p class="m-0">{{ $order->user->phone }}</p>
                                        <p class="m-0">Order: #<b>{{ $order->id }}</b></p>
                                        <p class="m-0">Order Type:
                                            <b>{{ ucfirst($order->order_type) }}</b>
                                        </p>
                                        <p class="m-0">Created At:
                                            <b>{{ $order->created_at->format('M d, Y h:i A') }}</b>
                                        </p>

                                    </div>



                                    <div class="p-3 mt-3" style="border: 2px solid black;">

                                        <p><strong>Delivery Charges:</strong>
                                            {{ number_format($order->delivery_charges, 2) }}{{ env('CURRENCY') }}
                                        </p>

                                        <p><strong>Driver Tip:</strong>
                                            {{ number_format($order->driver_tip, 2) }}{{ env('CURRENCY') }}
                                        </p>

                                        <p><strong>Total (Delivery + Tip):</strong>
                                            {{ number_format($driverAmount, 2) }}{{ env('CURRENCY') }}
                                        </p>

                                        <p><strong>Stripe Fee:</strong>
                                            2.9% of {{ number_format($driverAmount, 2) }} + 0.30 =
                                            {{ number_format($stripeFeeDriver, 2) }}{{ env('CURRENCY') }}
                                        </p>

                                        <p><strong>Driver Net Earning (Total - Stripe Fee):</strong>
                                            {{ number_format($driverEarning, 2) }}{{ env('CURRENCY') }}
                                        </p>

                                    </div>



                                </div>
                                <div class="col-md-7 px-3">
                                    <div class="col-md-12 px-3">

                                        <div class="row">
                                            <div class="col-1">

                                            </div>
                                            <div class="col-2">
                                                <p>Qty</p>
                                            </div>
                                            <div class="col-6">
                                                <p>Product Name</p>
                                            </div>
                                            <div class="col-3">
                                                <p>Price</p>
                                            </div>
                                        </div>
                                        <hr class="m-0 border-dark">
                                        <div class="row pt-2 pb-3">

                                            @foreach ($order->order_details as $products)
                                            @if ($order->status === 'pending')
                                            <div class="col-1">

                                            </div>
                                            @endif
                                            <div class="col-2">
                                                <p><b>{{ $products->quantity }}</b></p>
                                            </div>
                                            <div class="col-6">
                                                <p class="m-0"><b>{{ $products->product->name }}</b></p>
                                                @foreach ($products->order_add_ons as $addon)
                                                @if ($addon->addon)

                                                <ul>
                                                    <small>{{ $addon->addon->add_on_title->title }} <span class="float-right font-weight-bold"></span></small>
                                                    {{-- @if ($addon->addon->price == 0)
                                        @else --}}
                                                    <li><small>{{ $addon->addon->name }} <span class="float-right font-weight-bold">
                                                                {{ isset($addon->addon) && $addon->addon->price > 0 ? '$' . $addon->addon->price : '' }}
                                                            </span></small></li>
                                                    {{-- @endif --}}
                                                </ul>
                                                @endif
                                                @endforeach
                                                {{-- <p class="m-0" style="font-size: 14px ; font-weight: bold">
                                                            Special Instructions</p>
                                                        <p class="m-0" style="font-size: 13px ;">Special Instructions add
                                                            sme chesse slice piza</p> --}}
                                            </div>
                                            <div class="col-3 text-right">
                                                <p><b> {{ number_format($products->price, 2) }}{{ env('CURRENCY') }} </b></p>
                                            </div>
                                            @endforeach

                                        </div>
                                        <hr class="m-0 border-dark">
                                        <div class="row">
                                            <div class="col-9 text-right">
                                                <span>Subtotal</span>
                                            </div>
                                            <div class="col-3 text-right">
                                                <span><b> {{ number_format($order->sub_total, 2) }}{{ env('CURRENCY') }}</b></span>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-9 text-right">
                                                <span>Driver Tip</span>
                                            </div>
                                            <div class="col-3 text-right">
                                                <span><b> {{ number_format($order->driver_tip, 2) }}{{ env('CURRENCY') }}</b></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-9 text-right">
                                                <span>Service fee</span>
                                            </div>
                                            <div class="col-3 text-right">
                                                <span><b> {{ number_format($order->service_fee, 2) }}{{ env('CURRENCY') }}</b></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-9 text-right">
                                                <span>Delivery Charges</span>
                                            </div>
                                            <div class="col-3 text-right">
                                                <span><b> {{ number_format($order->delivery_charges, 2) }}{{ env('CURRENCY') }}</b></span>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-9 text-right">
                                                <span>Tax</span>
                                            </div>
                                            <div class="col-3 text-right">
                                                <span><b> {{ number_format($order->tax, 2) }}{{ env('CURRENCY') }}</b></span>
                                            </div>
                                        </div>
                                        <hr class="m-0 border-dark">
                                        <div class="row">
                                            <div class="col-9 text-right">
                                                <p>Total Amount</p>
                                            </div>
                                            <div class="col-3 text-right">
                                                <p><b>
                                                        {{ number_format($order->total, 2) }}{{ env('CURRENCY') }}</b>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-3 mt-3" style="border: 2px solid black;">
                                        <p><strong>Customer Name:</strong>
                                            {{ $order->user->first_name . ' ' . $order->user->last_name }}</p>
                                        <p><strong>Address: </strong> {{ $order->delivery_address }}</p>
                                        <p><strong>Phone: </strong> {{ $order->user->phone }}</p>
                                    </div>
                                    <div class="p-2 border-top-0" style="border: 2px solid black;">
                                        <p><b>Delivery Instruction:</b>{{ $order->instructions }}.</p>
                                    </div>
                                </div>

                            </div>
                            <div class="row">


                            </div>
                        </div>


                        <!-- Popup Sidebar -->
                        <div class="add_product_sidebar" id="add_product_sidebar" style="display: none;z-index:9999">
                            <button class="close-btn" id="product_sidebar_close">
                                <!-- Close Button Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320.591 320.591" width="13" height="13">
                                    <g>
                                        <path d="M30.391 318.583a30.37 30.37 0 0 1-21.56-7.288c-11.774-11.844-11.774-30.973 0-42.817L266.643 10.665c12.246-11.459 31.462-10.822 42.921 1.424 10.362 11.074 10.966 28.095 1.414 39.875L51.647 311.295a30.366 30.366 0 0 1-21.256 7.288z" fill="#000"></path>
                                        <path d="M287.9 318.583a30.37 30.37 0 0 1-21.257-8.806L8.83 51.963C-2.078 39.225-.595 20.055 12.143 9.146c11.369-9.736 28.136-9.736 39.504 0l259.331 257.813c12.243 11.462 12.876 30.679 1.414 42.922-.456.487-.927.958-1.414 1.414a30.368 30.368 0 0 1-23.078 7.288z" fill="#000"></path>
                                    </g>
                                </svg>
                            </button>
                            <h4>Products Detail</h4>
                            <div id="product_sidebar">
                                <div id="order_sidebar">
                                    <!-- Dynamic content will be loaded here -->
                                </div>
                            </div>

                            {{-- product detail  --}}

                            <div id="product_detail" style="position: fixed;z-index:99999; right: -430px; top: 0; width: 430px; height: 100%; background: #f8f9fa; border-left: 1px solid #ccc; box-shadow: -2px 0 5px rgba(0,0,0,0.1); transition: all 0.3s;">
                                <h4 class="p-3">Product Details</h4>
                                <button id="closeSidebarBtn" style="margin: 10px; padding: 5px 5px; background-color: red; color: white; border: none; border-radius: 5px; position: absolute; top: 0; right: 0; font-size: 14px; font-weight: 600;">Close</button>
                                <div class="pb-3 px-3">
                                    <div class="d-flex justify-content-center mb-2" id="product-image-container">
                                        <!-- Product image dynamically inserted here -->
                                    </div>
                                    <h6 class="m-0 pt-1" id="product-name">Product Name</h6>
                                    <p class="m-0" id="product-description" style="font-size: 14px; color: gray; font-weight: 500;">Product description</p>
                                    <h6 class="mt-4 mb-3">Additional Topping <span style="font-size: 13px; color: gray">Select Multiple</span></h6>
                                    <div id="additional-toppings">
                                        <!-- Addons will be inserted dynamically here -->
                                    </div>
                                    <!-- Quantity and Add to Order -->
                                    <div class="quantity-controls mt-3">
                                        <button class="btn btn-light" onclick="decreaseQuantity()">-</button>
                                        <span id="quantity" class="px-3">1</span>
                                        <button class="btn btn-light" onclick="increaseQuantity()">+</button>
                                    </div>
                                    <button id="add-to-order" class="btn-add mt-4" data-product-id="" data-order-id="">
                                        Add to Product • $0.00
                                    </button>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /.content -->
</div>
@endsection
@section('script')
<script>
    const sidebar = document.getElementById('driver_sidebar');
    const productSideBarCloseBtn = document.getElementById('product_sidebar_close');
    const productSidebar = document.getElementById('add_product_sidebar');

    // driver assign
    const assignDriverButton = document.querySelector('.assign_driver');
    const DriverSidebar = document.getElementById('driver_sidebar');
    const closeBtn = document.getElementById('closeSidebar');
    if (assignDriverButton) {

        assignDriverButton.addEventListener('click', () => {
            DriverSidebar.classList.toggle('open');
        });
    }

    closeBtn.addEventListener('click', () => {
        DriverSidebar.classList.remove('open');
    });



    // show product list
    document.querySelectorAll('.order_detail').forEach(button => {
        button.addEventListener('click', function() {
            const restaurantId = this.getAttribute('data-id');
            const orderId = this.getAttribute('order-id');
            const addProductSidebar = document.getElementById('add_product_sidebar');
            const orderSidebar = document.getElementById('order_sidebar');
            console.log(restaurantId, orderId, 'sdsdsdasdasdasdasdasdasasd');
            // Debugging: Check if elements exist
            if (!addProductSidebar) {
                console.error("Sidebar element (add_product_sidebar) not found!");
                return;
            }
            if (!orderSidebar) {
                console.error("Sidebar content element (order_sidebar) not found!");
                return;
            }

            const payload = {
                restaurant_id: restaurantId
                , order_id: orderId
            };


        });
    });

    // Close button functionality
    document.getElementById('product_sidebar_close').addEventListener('click', function() {
        const addProductSidebar = document.getElementById('add_product_sidebar');
        if (addProductSidebar) {
            addProductSidebar.style.display = "none"; // Hide sidebar
            addProductSidebar.classList.remove('open'); // Remove class
        }
    });

    // product detail

    document.addEventListener('click', function(event) {
        // Open sidebar logic
        if (event.target.closest('.open-modal-btn')) {
            const button = event.target.closest('.open-modal-btn');
            const productId = button.getAttribute('data-id');
            const orderId = button.getAttribute('order-id');
            const productDetailSidebar = document.getElementById('product_detail');

            // Fetch product details via AJAX

            const payload = {
                product_id: productId
                , order_id: orderId
            };


        }

        // Close sidebar logic
        if (event.target.id === 'closeSidebarBtn') {
            document.getElementById('product_detail').style.right = '-430px';
        }
    });

    // Additional functions
    let productPrice = 0;

    function toggleAdditionalTopping(element) {
        element.classList.toggle('selected');
    }

    function decreaseQuantity() {
        const quantityElem = document.getElementById('quantity');
        let quantity = parseInt(quantityElem.textContent, 10);
        if (quantity > 1) {
            quantity--;
            quantityElem.textContent = quantity;

            // Update price
            updateTotalPrice(quantity);
        }
    }

    function increaseQuantity() {
        const quantityElem = document.getElementById('quantity');
        let quantity = parseInt(quantityElem.textContent, 10);
        quantity++;
        quantityElem.textContent = quantity;

        // Update price
        updateTotalPrice(quantity);
    }

    function updateTotalPrice(quantity) {
        const totalPrice = productPrice * quantity;
        const addToOrderBtn = document.getElementById('add-to-order');
        addToOrderBtn.textContent = `Add to Product • $${totalPrice.toFixed(2)}`;
    }

    document.addEventListener('click', function(event) {
        // Handle Add to Product button click
        if (event.target.id === 'add-to-order') {
            const quantity = parseInt(document.getElementById('quantity').textContent, 10);
            const productId = event.target.getAttribute('data-product-id'); // Product ID passed dynamically
            const orderId = event.target.getAttribute('data-order-id'); // Order ID if available

            // Create the data object to send to the server
            const payload = {
                product_id: productId
                , quantity: quantity
                , order_id: orderId
            };



        }
    });


    document.addEventListener('click', function(event) {
        const button = event.target.closest('.delete_product');
        if (button) {
            const productId = button.getAttribute('data-product-id');
            const orderId = button.getAttribute('data-id');

            // Show a confirmation popup
            if (confirm('Are you sure you want to delete this product?')) {
                // Proceed with AJAX request
                const payload = {
                    product_id: productId
                    , order_id: orderId
                , };


            }
        }
    });

</script>
@endsection
