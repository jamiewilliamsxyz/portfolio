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

	// Show the header photo and name once the intro photo is out of view
	const header = document.querySelector("header");
	const brand = header.querySelector(".jpt-header-brand");
	const intro = document.querySelector(".jpt-intro-img, .jpt-intro-title");

	new IntersectionObserver(
		(entries) => {
			brand.classList.toggle(
				"jpt-brand-visible",
				!entries.at(-1).isIntersecting,
			);
		},
		{ rootMargin: `-${header.offsetHeight}px 0px 0px 0px` },
	).observe(intro);
})();
