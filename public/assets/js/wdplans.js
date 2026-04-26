function findPricingCard(element) {
    while (element && !element.classList.contains('pricing-card')) {
        element = element.parentElement;
    }
    return element;
}

function buyNow(button) {
    console.log('Processing payment for button:', button);

    // Find the parent card using direct parent traversal
    const card = findPricingCard(button);
    console.log('Found card:', card);
 
    if (!card) {
        console.error("Could not find pricing card");
        resetButton(button);
        return;
    }

    const packageName = card.querySelector('#name').textContent;
    const price = card.querySelector('#price').textContent.replace('RS ', '');
    const packageId = card.querySelector('#id').textContent;

    console.log("Package details:", { packageName, price, packageId }); 

    if (!packageName || !price || !packageId) {
        showError("Missing package details");
        resetButton(button);
        return;
    }

    const form = new FormData();
    form.append("name", packageName);
    form.append("price", price);
    form.append("package_id", packageId);

    var xhr = new XMLHttpRequest();
    xhr.open("POST", `${ROOT}/PaymentController/process`, true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.setRequestHeader('Accept', 'application/json');

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            try{
            const contentType = xhr.getResponseHeader("Content-Type");
            if (!contentType || !contentType.includes("application/json")) {
                throw new Error("Server returned invalid response type");
            }
            var data = JSON.parse(xhr.responseText);
            console.log("Received data:", data);

            if (xhr.status !== 200) {
                throw new Error(data.error || "Server error occurred");
            }

            if (data.error === 'Authentication required' && data.redirect) {
                console.log('Authentication required, redirecting to login...');
                window.location.href = data.redirect;
                return;
            }

            if (data.error) {
                throw new Error(data.error);
            }

            console.log("Received data:", data);
            configurePayhere(data, button, packageId);


            
        } catch(e){
            console.error("Error parsing response:", e);
            resetButton(button);
            showError("An error occurred. Please try again.");
        }
        }
    };
    xhr.onerror = function() {
        console.error("Request failed");
        resetButton(button);
        showError("Network error occurred. Please check your connection.");
    };

    button.disabled = true;
    button.innerHTML = 'Processing...';
    xhr.send(form);
}

function showError(message) {
    console.error(message);
    alert(message);
}

function configurePayhere(data, button, packageId) {
    payhere.onCompleted = function onCompleted(orderId) {
        console.log("Payment completed. OrderID:" + orderId);
        //window.location.href = `${ROOT}/ClientPlansController/paymentSuccess`;
        window.location.href = `${ROOT}/ClientPlansController/paymentSuccess?order_id=${orderId}&package_id=${packageId}&client_id=${data.client_id}`;

    };

    payhere.onDismissed = function onDismissed() {
        console.log("Payment dismissed");
        resetButton(button);
        alert("Payment cancelled. Please try again.");
    };

    payhere.onError = function onError(error) {
        console.log("Error:" + error);
        resetButton(button);
        alert("Payment error occurred. Please try again.");
    };

    const payment = {
        sandbox: true,
        merchant_id: data.merchant_id,
        return_url: `${ROOT}/ClientPlansController/paymentSuccess`,
        cancel_url: `${ROOT}/ClientPlansController/paymentCancelled`,
        notify_url: `https://e8af-2402-4000-2150-7b98-e187-c747-30be-85dc.ngrok-free.app/PaymentController/notify`,
        order_id: data.order_id,
        items: data.name,
        amount: data.price,
        currency: data.currency,
        hash: data.hash,
        first_name: data.first_name || "User",
        last_name: data.last_name || "",
        email: data.email || "",
        phone: data.phone || "",
        address: data.address || "",
        city: data.city || "",
        country: "Sri Lanka",
        custom_1: packageId,
        custom_2: data.client_id || '',  // Add client_id as custom parameter
    };

    payhere.startPayment(payment);
}

function resetButton(button) {
    if (button) {
        button.disabled = false;
        button.innerHTML = 'Pay & Join Now';
    }
}
