function parseKeywordTags(keywordString) {
    if (!keywordString) {
        return [];
    }
    return keywordString.split(",").map((tag) => tag.trim()).filter(Boolean);
}

/* ==========================================================================
   Toast Notifications
   ========================================================================== */
const toastEl = document.getElementById("toast");
let toastTimer = null;

function showToast(message) {
    if (!toastEl) return;
    toastEl.textContent = message;
    toastEl.classList.add("is-visible");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toastEl.classList.remove("is-visible");
    }, 2400);
}

/* ==========================================================================
   Copy Email Buttons
   ========================================================================== */
async function copyEmailToClipboard(email) {
    if (!email) return;
    try {
        await navigator.clipboard.writeText(email);
        showToast(`Copied ${email}`);
    } catch {
        const input = document.createElement("input");
        input.value = email;
        document.body.appendChild(input);
        input.select();
        document.execCommand("copy");
        input.remove();
        showToast(`Copied ${email}`);
    }
}

document.querySelectorAll("[data-copy-email]").forEach((btn) => {
    btn.addEventListener("click", () => {
        copyEmailToClipboard(btn.getAttribute("data-copy-email"));
    });
});

/* ==========================================================================
   Mobile Menu Toggle
   ========================================================================== */
const toggle = document.querySelector(".toggle");
const menu = document.querySelector(".nav-menu");

const barsIcon = `<svg class="icon" viewBox="0 0 24 24" width="18px" height="18px" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="7" x2="20" y2="7"></line><line x1="4" y1="12" x2="20" y2="12"></line><line x1="4" y1="17" x2="20" y2="17"></line></svg>`;
const timesIcon = `<svg class="icon" viewBox="0 0 24 24" width="18px" height="18px" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>`;

function toggleMenu() {
    if (!menu || !toggle) return;
    const isExpanded = menu.classList.contains("active");
    if (isExpanded) {
        menu.classList.remove("active");
        toggle.innerHTML = barsIcon;
        toggle.setAttribute("aria-expanded", "false");
    } else {
        menu.classList.add("active");
        toggle.innerHTML = timesIcon;
        toggle.setAttribute("aria-expanded", "true");
    }
}

if (toggle && menu) {
    toggle.addEventListener("click", toggleMenu, false);
}

/* ==========================================================================
   Theme Toggle
   ========================================================================== */
const themeToggle = document.getElementById("theme-toggle");

function toggleColorTheme() {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    const nextTheme = isDark ? "light" : "dark";
    document.documentElement.setAttribute("data-theme", nextTheme);
    localStorage.setItem("theme", nextTheme);
    if (themeToggle) {
        themeToggle.setAttribute("aria-pressed", nextTheme === "dark" ? "true" : "false");
    }
    showToast(nextTheme === "dark" ? "Switched to dark mode" : "Switched to light mode");
}

if (themeToggle) {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark";
    themeToggle.setAttribute("aria-pressed", isDark ? "true" : "false");
    themeToggle.addEventListener("click", toggleColorTheme);
}

/* ==========================================================================
   Live Addis Ababa Clock
   ========================================================================== */
const clockEl = document.getElementById("local-clock");
if (clockEl) {
    const tz = clockEl.dataset.tz || "Africa/Addis_Ababa";
    const formatter = new Intl.DateTimeFormat("en-US", {
        timeZone: tz,
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: true,
    });
    const updateClock = () => {
        clockEl.textContent = formatter.format(new Date());
    };
    updateClock();
    setInterval(updateClock, 1000);
}

/* ==========================================================================
   Mouse-Tracking Spotlight Cards + Precision Cursor Indicator
   ========================================================================== */
if (window.matchMedia("(pointer: fine)").matches) {
    document.querySelectorAll(".spotlight-card").forEach((card) => {
        card.addEventListener("mousemove", (event) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty("--mx", `${event.clientX - rect.left}px`);
            card.style.setProperty("--my", `${event.clientY - rect.top}px`);
        }, { passive: true });
    });

    const cursorAura = document.getElementById("cursor-aura");
    const cursorRing = document.getElementById("cursor-ring");
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (cursorAura && cursorRing && !prefersReducedMotion) {
        let targetX = -200;
        let targetY = -200;
        let auraX = -200;
        let auraY = -200;
        let ringX = -200;
        let ringY = -200;
        let isVisible = false;
        let rafId = null;

        const interactiveSelector = 'a, button, [role="button"], input, select, textarea, .project-card, .stack-chip, .cal-day, .slot-btn';

        function animateCursor() {
            ringX += (targetX - ringX) * 0.24;
            ringY += (targetY - ringY) * 0.24;
            auraX += (targetX - auraX) * 0.12;
            auraY += (targetY - auraY) * 0.12;

            cursorRing.style.transform = `translate3d(${ringX}px, ${ringY}px, 0)`;
            cursorAura.style.transform = `translate3d(${auraX}px, ${auraY}px, 0)`;

            if (isVisible || Math.abs(targetX - auraX) > 0.5 || Math.abs(targetY - auraY) > 0.5) {
                rafId = requestAnimationFrame(animateCursor);
            } else {
                rafId = null;
            }
        }

        document.addEventListener("mousemove", (event) => {
            targetX = event.clientX;
            targetY = event.clientY;
            if (!isVisible) {
                ringX = targetX;
                ringY = targetY;
                auraX = targetX;
                auraY = targetY;
                isVisible = true;
                cursorRing.classList.add("is-active");
                cursorAura.classList.add("is-active");
            }
            if (!rafId) {
                rafId = requestAnimationFrame(animateCursor);
            }

            const overInteractive = event.target && event.target.closest ? Boolean(event.target.closest(interactiveSelector)) : false;
            cursorRing.classList.toggle("is-hover", overInteractive);
        }, { passive: true });

        document.addEventListener("mousedown", () => {
            cursorRing.classList.add("is-down");
        });

        document.addEventListener("mouseup", () => {
            cursorRing.classList.remove("is-down");
        });

        document.addEventListener("mouseleave", () => {
            isVisible = false;
            cursorRing.classList.remove("is-active", "is-hover", "is-down");
            cursorAura.classList.remove("is-active");
        });
    }
}

/* ==========================================================================
   Command Palette (Cmd+K / Ctrl+K)
   ========================================================================== */
const cmdPalette = document.getElementById("cmd-palette");
const cmdOpenBtn = document.getElementById("cmd-open");
const cmdInput = document.getElementById("cmd-input");
const cmdList = document.getElementById("cmd-list");

if (cmdPalette && cmdInput && cmdList) {
    const cmdItems = Array.from(cmdList.querySelectorAll(".cmd-item"));
    let selectedIndex = 0;

    function getVisibleCmdItems() {
        return cmdItems.filter((item) => !item.hidden);
    }

    function updateCmdSelection() {
        const visible = getVisibleCmdItems();
        if (selectedIndex >= visible.length) selectedIndex = 0;
        if (selectedIndex < 0) selectedIndex = Math.max(0, visible.length - 1);
        visible.forEach((item, i) => {
            item.classList.toggle("is-selected", i === selectedIndex);
        });
    }

    function openCmdPalette() {
        cmdPalette.hidden = false;
        document.body.style.overflow = "hidden";
        cmdInput.value = "";
        cmdItems.forEach((item) => { item.hidden = false; });
        selectedIndex = 0;
        updateCmdSelection();
        cmdInput.focus();
    }

    function closeCmdPalette() {
        if (cmdPalette.hidden) return;
        cmdPalette.hidden = true;
        document.body.style.overflow = "";
    }

    function executeCmdItem(item) {
        if (!item) return;
        const type = item.dataset.cmdType;
        const value = item.dataset.cmdValue;
        closeCmdPalette();

        if (type === "url" && value) {
            window.location.href = value;
        } else if (type === "external" && value) {
            window.open(value, "_blank", "noopener,noreferrer");
        } else if (type === "copy-email" && value) {
            copyEmailToClipboard(value);
        } else if (type === "toggle-theme") {
            toggleColorTheme();
        }
    }

    if (cmdOpenBtn) {
        cmdOpenBtn.addEventListener("click", openCmdPalette);
    }

    cmdPalette.addEventListener("click", (event) => {
        if (event.target === cmdPalette) {
            closeCmdPalette();
        }
    });

    cmdInput.addEventListener("input", () => {
        const q = cmdInput.value.trim().toLowerCase();
        cmdItems.forEach((item) => {
            const hay = `${item.textContent} ${item.dataset.cmdKeywords || ""}`.toLowerCase();
            item.hidden = q !== "" && !hay.includes(q);
        });
        selectedIndex = 0;
        updateCmdSelection();
    });

    cmdItems.forEach((item) => {
        item.addEventListener("click", () => executeCmdItem(item));
    });

    document.addEventListener("keydown", (event) => {
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === "k") {
            event.preventDefault();
            if (cmdPalette.hidden) {
                openCmdPalette();
            } else {
                closeCmdPalette();
            }
            return;
        }

        if (cmdPalette.hidden) return;

        if (event.key === "Escape") {
            event.preventDefault();
            closeCmdPalette();
        } else if (event.key === "ArrowDown") {
            event.preventDefault();
            selectedIndex += 1;
            updateCmdSelection();
        } else if (event.key === "ArrowUp") {
            event.preventDefault();
            selectedIndex -= 1;
            updateCmdSelection();
        } else if (event.key === "Enter") {
            event.preventDefault();
            const visible = getVisibleCmdItems();
            executeCmdItem(visible[selectedIndex]);
        }
    });
}

/* ==========================================================================
   Project Filter Pills
   ========================================================================== */
const projectFilter = document.getElementById("project-filter");

if (projectFilter) {
    const filterPills = projectFilter.querySelectorAll(".filter-pill");
    const projectCards = document.querySelectorAll(".project-section .project-card");

    projectFilter.addEventListener("click", (event) => {
        const pill = event.target.closest(".filter-pill");
        if (!pill) return;

        filterPills.forEach((filterPill) => {
            filterPill.classList.remove("is-active");
            filterPill.setAttribute("aria-pressed", "false");
        });
        pill.classList.add("is-active");
        pill.setAttribute("aria-pressed", "true");

        const selectedTag = pill.dataset.tag;

        projectCards.forEach((card) => {
            if (selectedTag === "all") {
                card.classList.remove("hidden");
                return;
            }
            const cardTags = card.dataset.tags ? card.dataset.tags.split(",") : [];
            card.classList.toggle("hidden", !cardTags.includes(selectedTag));
        });
    });
}

/* ==========================================================================
   Scroll Reveal Choreography
   ========================================================================== */
const revealElements = document.querySelectorAll(".reveal");

if (revealElements.length > 0) {
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
        revealElements.forEach((el) => el.classList.add("is-visible"));
    } else {
        document.documentElement.classList.add("js-reveal");
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.01, rootMargin: "0px 0px -2% 0px" }
        );
        revealElements.forEach((el) => revealObserver.observe(el));
    }
}

/* ==========================================================================
   Interactive Project Gallery Modal
   ========================================================================== */
const projectModal = document.getElementById("project-modal");

if (projectModal) {
    const modalPanel = projectModal.querySelector(".modal-panel");
    const modalClose = projectModal.querySelector(".modal-close");
    const galleryViewport = projectModal.querySelector(".modal-gallery-viewport");
    const galleryPrev = projectModal.querySelector(".gallery-prev");
    const galleryNext = projectModal.querySelector(".gallery-next");
    const galleryCounter = projectModal.querySelector(".gallery-counter");
    const modalThumbnails = projectModal.querySelector(".modal-thumbnails");
    const modalTitle = projectModal.querySelector(".modal-title");
    const modalTags = projectModal.querySelector(".modal-tags");
    const modalDescription = projectModal.querySelector(".modal-description");
    const modalLiveLink = projectModal.querySelector(".modal-button-live");
    const modalGithubLink = projectModal.querySelector(".modal-button-github");
    const modalCards = document.querySelectorAll('[role="button"][data-modal-title]');
    const focusableSelector = 'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';

    let activeCard = null;
    let isModalOpen = false;
    let galleryImages = [];
    let currentGalleryIndex = 0;

    function getModalImageUrl(imagePath) {
        if (!imagePath) return "";
        if (imagePath.startsWith("http://") || imagePath.startsWith("https://") || imagePath.startsWith("/")) {
            return imagePath;
        }
        return `/storage/${imagePath}`;
    }

    function getFocusableElements(container) {
        return Array.from(container.querySelectorAll(focusableSelector)).filter(
            (element) => !element.hasAttribute("disabled") && element.getAttribute("tabindex") !== "-1"
        );
    }

    function renderModalTags(tagString) {
        modalTags.innerHTML = "";
        parseKeywordTags(tagString).forEach((tag) => {
            const tagElement = document.createElement("span");
            tagElement.textContent = tag;
            modalTags.appendChild(tagElement);
        });
    }

    function setGalleryImage(index) {
        if (!galleryImages.length) return;
        currentGalleryIndex = (index + galleryImages.length) % galleryImages.length;
        const img = galleryImages[currentGalleryIndex];

        if (galleryViewport) {
            const currentPicture = galleryViewport.querySelector(".modal-picture");
            const newPicture = document.createElement("picture");
            newPicture.className = "modal-picture";

            if (img.avif_srcset) {
                const sAvif = document.createElement("source");
                sAvif.className = "modal-source-avif";
                sAvif.type = "image/avif";
                sAvif.srcset = img.avif_srcset;
                sAvif.sizes = "(max-width: 800px) 100vw, 800px";
                newPicture.appendChild(sAvif);
            }

            if (img.webp_srcset) {
                const sWebp = document.createElement("source");
                sWebp.className = "modal-source-webp";
                sWebp.type = "image/webp";
                sWebp.srcset = img.webp_srcset;
                sWebp.sizes = "(max-width: 800px) 100vw, 800px";
                newPicture.appendChild(sWebp);
            }

            const newImg = document.createElement("img");
            newImg.className = "modal-image";
            newImg.src = img.display_webp || img.src || "";
            newImg.alt = img.alt || modalTitle.textContent || "Project preview";
            newImg.loading = "eager";
            newImg.decoding = "async";

            const updateOrientation = () => {
                if (newImg.naturalWidth && newImg.naturalHeight) {
                    const isPortrait = newImg.naturalHeight > newImg.naturalWidth;
                    galleryViewport.classList.toggle("is-portrait", isPortrait);
                }
            };

            if (newImg.complete && newImg.naturalWidth) {
                updateOrientation();
            } else {
                newImg.addEventListener("load", updateOrientation, { once: true });
            }

            newPicture.appendChild(newImg);

            if (currentPicture) {
                currentPicture.replaceWith(newPicture);
            } else {
                galleryViewport.prepend(newPicture);
            }
        }

        if (galleryCounter) {
            galleryCounter.textContent = `${currentGalleryIndex + 1} / ${galleryImages.length}`;
        }

        if (modalThumbnails) {
            modalThumbnails.querySelectorAll(".modal-thumb").forEach((thumb, i) => {
                const isActive = i === currentGalleryIndex;
                thumb.classList.toggle("is-active", isActive);
                thumb.setAttribute("aria-selected", isActive ? "true" : "false");
            });
        }
    }

    function openProjectModal(card) {
        activeCard = card;
        modalTitle.textContent = card.dataset.modalTitle || "";
        modalDescription.textContent = card.dataset.modalDescription || "";
        renderModalTags(card.dataset.modalTags || "");

        const liveUrl = card.dataset.modalUrl || "";
        const githubUrl = card.dataset.modalGithub || "";
        modalLiveLink.href = liveUrl || "#";
        modalLiveLink.hidden = !liveUrl;
        modalGithubLink.href = githubUrl || "#";
        modalGithubLink.hidden = !githubUrl;

        galleryImages = [];
        try {
            if (card.dataset.modalImages) {
                galleryImages = JSON.parse(card.dataset.modalImages);
            }
        } catch {
            galleryImages = [];
        }

        if (!galleryImages.length) {
            const cardImg = card.querySelector("picture img, img");
            const fallbackSrc = cardImg && cardImg.currentSrc ? cardImg.currentSrc : getModalImageUrl(card.dataset.modalImage || "");
            if (fallbackSrc) {
                galleryImages = [{
                    src: fallbackSrc,
                    thumb: fallbackSrc,
                    avif_srcset: "",
                    webp_srcset: "",
                    alt: card.dataset.modalTitle || "Project preview"
                }];
            }
        }

        if (modalThumbnails) {
            modalThumbnails.innerHTML = "";
            if (galleryImages.length > 1) {
                galleryImages.forEach((img, i) => {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "modal-thumb" + (i === 0 ? " is-active" : "");
                    btn.setAttribute("role", "tab");
                    btn.setAttribute("aria-label", `View screenshot ${i + 1}`);
                    btn.setAttribute("aria-selected", i === 0 ? "true" : "false");

                    const thumbImg = document.createElement("img");
                    thumbImg.src = img.thumb || img.src;
                    thumbImg.alt = img.alt || "";
                    thumbImg.width = 72;
                    thumbImg.height = 44;
                    thumbImg.loading = "lazy";
                    thumbImg.decoding = "async";

                    btn.appendChild(thumbImg);
                    btn.addEventListener("click", () => setGalleryImage(i));
                    modalThumbnails.appendChild(btn);
                });
                modalThumbnails.hidden = false;
            } else {
                modalThumbnails.hidden = true;
            }
        }

        const isMulti = galleryImages.length > 1;
        if (galleryPrev) galleryPrev.hidden = !isMulti;
        if (galleryNext) galleryNext.hidden = !isMulti;
        if (galleryCounter) galleryCounter.hidden = !isMulti;

        setGalleryImage(0);

        projectModal.hidden = false;
        projectModal.classList.add("is-open");
        document.body.style.overflow = "hidden";
        isModalOpen = true;
        modalClose.focus();
    }

    function closeProjectModal() {
        if (!isModalOpen) return;
        projectModal.classList.remove("is-open");
        projectModal.hidden = true;
        document.body.style.overflow = "";
        if (galleryViewport) galleryViewport.classList.remove("is-portrait");
        isModalOpen = false;
        if (activeCard) {
            activeCard.focus();
            activeCard = null;
        }
    }

    if (galleryPrev) galleryPrev.addEventListener("click", () => setGalleryImage(currentGalleryIndex - 1));
    if (galleryNext) galleryNext.addEventListener("click", () => setGalleryImage(currentGalleryIndex + 1));

    modalCards.forEach((card) => {
        card.addEventListener("click", (event) => {
            if (event.target.closest(".project-links")) return;
            openProjectModal(card);
        });
        card.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                openProjectModal(card);
            }
        });
    });

    modalClose.addEventListener("click", closeProjectModal);
    projectModal.addEventListener("click", (event) => {
        if (event.target === projectModal) closeProjectModal();
    });

    document.addEventListener("keydown", (event) => {
        if (!isModalOpen) return;
        if (event.key === "Escape") {
            event.preventDefault();
            closeProjectModal();
        } else if (event.key === "ArrowLeft" && galleryImages.length > 1) {
            event.preventDefault();
            setGalleryImage(currentGalleryIndex - 1);
        } else if (event.key === "ArrowRight" && galleryImages.length > 1) {
            event.preventDefault();
            setGalleryImage(currentGalleryIndex + 1);
        } else if (event.key === "Tab") {
            const focusableElements = getFocusableElements(modalPanel);
            if (!focusableElements.length) return;
            const first = focusableElements[0];
            const last = focusableElements[focusableElements.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
}

/* Free Consulting Booking Calendar is self-initialized inline in welcome.blade.php for zero external asset dependency. */
