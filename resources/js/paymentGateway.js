function payWithSkoolPay(data) {
	// console.log('my current location origin', window.location.origin);
	const myOptions = {
		transaction_id: data["request_id"], // Replace with your unique request ID
		public_key: data["public_key"], //MzA2MTlhMTlmNjNmNTQ5NGVhMjkyY2Vk Replace with your OlevelVerify public key
		merchant_code: data["merchant_id"], //SP13760254 Replace with your SkoolPay app code (optional)
		customer: {
			unique_id: data["customer_email"],
			first_name: data["customer_fname"],
			last_name: data["customer_lname"],
			middle_name: data["customer_mname"],
			email: data["customer_email"],
			phone: data["customer_phone"],
		},
		split_items: data['transaction_items'],
		callback_url: "https://my_callback_url.test",
		hash_type: "sha256",
		hash: "bec7cf8e7b43efe53ff87ea42ad52f6262e7639a8ee003cf32d3623c391add5e",
		onSuccess: (response) => {
            console.log("Payment successful! Reference:", response);
			axios
				.get(`/payment/verify/skool_pay/${response.data.data.transactionReference}`)
				.then((res) => {
					eventBus.$emit("PaymentSuccessful")
				})
                .catch((err) => {
                    console.log(err.response);
                    eventBus.$emit("PaymentFailed");
                })
		},
		onClose: () => {
			console.log("SkoolPay closed");
		},
		onReady: () => {
			console.log("Edutams Pay Initiated");
		},
		onError: (error) => {
			console.log("Edutams Pay has Error", error);
		},
	};

	const skoolPay = new SkoolPay(myOptions);
	skoolPay.init();
}

function generateRandomString(length) {
	// Define the character set
	const characters =
		"ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
	let result = "";

	// Loop to generate random characters
	for (let i = 0; i < length; i++) {
		result += characters.charAt(
			Math.floor(Math.random() * characters.length)
		);
	}

	return result;
}

module.exports = { payWithSkoolPay };
