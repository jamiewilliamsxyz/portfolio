(() => {
	const dialog = document.querySelector(".jpt-lightbox");
	const stage = dialog.querySelector(".jpt-lightbox-stage");
	const caption = dialog.querySelector("#jpt-lightbox-caption");
	const count = dialog.querySelector(".jpt-lightbox-count");
	const links = [
		...document.querySelectorAll(".jpt-project-content .wp-caption > a"),
	];
	let current = 0;

	const show = (index) => {
		current = (index + links.length) % links.length;

		const link = links[current];
		const thumb = link.querySelector("img");
		const image = new Image();

		image.src = link.href;
		image.alt = thumb.alt;
		image.classList.toggle(
			"jpt-lightbox-tall",
			Number(thumb.getAttribute("height")) >
				Number(thumb.getAttribute("width")),
		);

		caption.textContent =
			link.parentElement.querySelector(".wp-caption-text").textContent;
		count.textContent = `${current + 1} of ${links.length}`;
		stage.replaceChildren(image);
		stage.scrollTop = 0;
	};

	links.forEach((link, index) => {
		link.addEventListener("click", (event) => {
			if (event.ctrlKey || event.metaKey || event.shiftKey) {
				return;
			}

			event.preventDefault();
			show(index);
			dialog.showModal();
		});
	});

	dialog.addEventListener("click", (event) => {
		if (event.target === stage) {
			dialog.close();
		} else if (event.target.dataset.step) {
			show(current + Number(event.target.dataset.step));
		}
	});

	dialog.addEventListener("keydown", (event) => {
		if (event.key === "ArrowLeft") {
			show(current - 1);
		} else if (event.key === "ArrowRight") {
			show(current + 1);
		}
	});
})();
