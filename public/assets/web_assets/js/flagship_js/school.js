function showContent(secondSection) {
	// Hide all sections
	document
		.querySelectorAll(
			".overview-details, .admission-details, .gallery-details, .contact-details"
		)
		.forEach((content) => {
			content.style.display = "none";
		});

	// Show the selected section
	document.getElementById(secondSection).style.display = "flex";

	// Highlight the active tab
	document.querySelectorAll(".list").forEach((tab) => {
		tab.classList.remove("active");
	});
	document
		.querySelector(`[onclick="showContent('${secondSection}')"]`)
		.classList.add("active");
}
