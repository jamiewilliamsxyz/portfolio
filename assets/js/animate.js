(() => {
	const observer = new IntersectionObserver(
		(entries) => {
			// Runs when observed elements enter/leave the viewport
			entries.forEach((entry) => {
				if (!entry.isIntersecting) {
					return;
				}

				entry.target
					.querySelector(".jpt-fade-in-up")
					.classList.add("jpt-in-view");
				observer.unobserve(entry.target);
			});
		},
		{ rootMargin: "-60px 0px -60px 0px" },
	);

	document.querySelectorAll(".jpt-observe").forEach((el) => {
		observer.observe(el);
	});
})();
