document.addEventListener("DOMContentLoaded", () => {
	const copyBtn = document.getElementById("copy-code-btn");
	const printBtn = document.getElementById("print-btn");
	const downloadBtn = document.getElementById("download-btn");
	const shareBtn = document.getElementById("share-btn");
	const codeContent = document.getElementById("code-content");

	const flashLabel = (button, message) => {
		const label = button.querySelector(".btn-label") || button;
		const original = label.textContent;
		label.textContent = message;
		setTimeout(() => {
			label.textContent = original;
		}, 2000);
	};

	if (codeContent) {
		if (copyBtn) {
			copyBtn.addEventListener("click", () => {
				navigator.clipboard.writeText(codeContent.innerText).then(() => {
					flashLabel(copyBtn, "Copied!");
				});
			});
		}

		if (printBtn) {
			printBtn.addEventListener("click", () => {
				window.print();
			});
		}

		if (downloadBtn) {
			downloadBtn.addEventListener("click", () => {
				const filename = downloadBtn.dataset.filename || "snippet.txt";
				const content = codeContent.innerText;
				const blob = new Blob([content], { type: "text/plain" });
				const url = URL.createObjectURL(blob);
				const a = document.createElement("a");
				a.href = url;
				a.download = filename;
				document.body.appendChild(a);
				a.click();
				document.body.removeChild(a);
				URL.revokeObjectURL(url);
			});
		}

		if (shareBtn) {
			shareBtn.addEventListener("click", () => {
				const link = shareBtn.dataset.shortlink;
				if (link) {
					navigator.clipboard.writeText(link).then(() => {
						flashLabel(shareBtn, "Link copied!");
					});
				}
			});
		}
	}

	const scrollToTopBtn = document.getElementById("scroll-to-top-btn");

	if (scrollToTopBtn) {
		let scrollTicking = false;

		const updateScrollBtn = () => {
			if (window.scrollY > 400) {
				scrollToTopBtn.classList.remove("hidden");
			} else {
				scrollToTopBtn.classList.add("hidden");
			}
			scrollTicking = false;
		};

		window.addEventListener(
			"scroll",
			() => {
				if (!scrollTicking) {
					window.requestAnimationFrame(updateScrollBtn);
					scrollTicking = true;
				}
			},
			{ passive: true },
		);

		scrollToTopBtn.addEventListener("click", () => {
			window.scrollTo({
				top: 0,
				behavior: "smooth",
			});
		});
	}
});
