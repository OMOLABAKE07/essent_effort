function skool_payment(data) {
	// console.log('my current location origin', window.location.origin);
	const myOptions = {
		transaction_id: generateRandomString(10), // Replace with your unique request ID
		public_key: "ZTliZDE2YWNkZTI1MzczMmQyODcwOWMw", //MzA2MTlhMTlmNjNmNTQ5NGVhMjkyY2Vk Replace with your OlevelVerify public key
		merchant_code: "SP25719340", //SP13760254 Replace with your SkoolPay app code (optional)
		customer: {
			unique_id: "bgc_001",
			first_name: "Bibire",
			last_name: "Olaoluwa",
			middle_name: "Damilare",
			email: "bibire@gmail.com",
			phone: "08122377908",
		},
		split_items: [
			{
				item_description:
					"user_unique_id | Adewale John Michel | 2021/2022| Application Fee",
				item_amount: 5000, //Amount to pay in Naira
				item_revenue_code: "RV_5674389021", //RV_7853940621
			},
			{
				item_description:
					"user_unique_id | Adewale John Michel | 2021/2022| Admission Fee",
				item_amount: 5000, //Amount to pay in Naira
				item_revenue_code: "RV_8124059376", //RV_7853940621
			},
		],
		callback_url: "https://my_callback_url.test",
		hash_type: "sha256",
		hash: "bec7cf8e7b43efe53ff87ea42ad52f6262e7639a8ee003cf32d3623c391add5e",
		onSuccess: (response) => {
			console.log("Payment successful! Reference:", response);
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
