/* ==========================================================================
   SMK PRUDENT SCHOOL — Interactive Scripts & Animations
   ========================================================================== */

(() => {
    const htmlEl = document.documentElement;
    const siteHeader = document.getElementById("siteHeader");
    const scrollProgress = document.getElementById("scrollProgress");
    const backToTopBtn = document.getElementById("backToTop");
    const themeToggle = document.getElementById("themeToggle");
    const hamburgerBtn = document.getElementById("hamburgerBtn");
    const navLinks = document.getElementById("navLinks");
    const navItems = document.querySelectorAll(".nav-link");
    const sections = document.querySelectorAll("main section[id]");

    /* ----------------------------------------------------------------------
       1. Theme Toggle (Dark / Light)
       ---------------------------------------------------------------------- */
    const savedTheme = localStorage.getItem("prudent-theme");
    if (savedTheme === "light" || savedTheme === "dark") {
        htmlEl.setAttribute("data-theme", savedTheme);
    } else if (!htmlEl.getAttribute("data-theme")) {
        htmlEl.setAttribute("data-theme", "dark");
    }

    themeToggle?.addEventListener("click", () => {
        const current = htmlEl.getAttribute("data-theme") === "light" ? "light" : "dark";
        const next = current === "dark" ? "light" : "dark";
        htmlEl.setAttribute("data-theme", next);
        localStorage.setItem("prudent-theme", next);
        themeToggle.setAttribute(
            "aria-label",
            next === "light" ? "Aktifkan mode malam" : "Aktifkan mode siang"
        );
        if (typeof showToast === "function") {
            showToast(next === "light" ? "Mode Siang aktif ☀️" : "Mode Malam aktif 🌙");
        }
    });

    /* ----------------------------------------------------------------------
       2. Mobile Navigation Drawer
       ---------------------------------------------------------------------- */
    const closeMobileMenu = () => {
        navLinks?.classList.remove("open");
        hamburgerBtn?.classList.remove("open");
        hamburgerBtn?.setAttribute("aria-expanded", "false");
        document.querySelectorAll(".nav-item-dropdown.mobile-open").forEach((item) => {
            item.classList.remove("mobile-open");
        });
    };

    hamburgerBtn?.addEventListener("click", (e) => {
        e.stopPropagation();
        const isOpen = navLinks.classList.toggle("open");
        hamburgerBtn.classList.toggle("open", isOpen);
        hamburgerBtn.setAttribute("aria-expanded", String(isOpen));
    });

    document.querySelectorAll(".dropdown-trigger").forEach((trigger) => {
        trigger.addEventListener("click", (e) => {
            if (window.innerWidth <= 960) {
                e.preventDefault();
                e.stopPropagation();
                const parent = trigger.closest(".nav-item-dropdown");
                const willOpen = !parent?.classList.contains("mobile-open");
                document.querySelectorAll(".nav-item-dropdown.mobile-open").forEach((item) => {
                    if (item !== parent) item.classList.remove("mobile-open");
                });
                parent?.classList.toggle("mobile-open", willOpen);
                trigger.setAttribute("aria-expanded", String(willOpen));
            }
        });
    });

    navItems.forEach((link) => {
        if (link.classList.contains("dropdown-trigger")) return;
        link.addEventListener("click", () => {
            closeMobileMenu();
        });
    });

    document.querySelectorAll(".dropdown-link").forEach((link) => {
        link.addEventListener("click", () => {
            closeMobileMenu();
        });
    });

    document.addEventListener("click", (e) => {
        if (
            navLinks?.classList.contains("open") &&
            !navLinks.contains(e.target) &&
            !hamburgerBtn?.contains(e.target)
        ) {
            closeMobileMenu();
        }
    });

    /* ----------------------------------------------------------------------
       3. Scroll Progress, Sticky Header, Back-to-Top & Scrollspy
       ---------------------------------------------------------------------- */
    const handleScroll = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;

        if (scrollProgress) {
            scrollProgress.style.width = `${progress}%`;
        }

        if (siteHeader) {
            siteHeader.classList.toggle("scrolled", scrollTop > 24);
        }

        if (backToTopBtn) {
            backToTopBtn.classList.toggle("visible", scrollTop > 420);
        }

        let currentId = "beranda";
        sections.forEach((section) => {
            const top = section.offsetTop - 130;
            if (scrollTop >= top) {
                currentId = section.id;
            }
        });

        navItems.forEach((link) => {
            const target = link.getAttribute("href")?.replace("#", "");
            link.classList.toggle("active", target === currentId);
        });
    };

    window.addEventListener("scroll", handleScroll, { passive: true });
    handleScroll();

    backToTopBtn?.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
    });

    /* ----------------------------------------------------------------------
       4. Scroll Reveal Animations (IntersectionObserver)
       ---------------------------------------------------------------------- */
    const revealEls = document.querySelectorAll(".reveal-up, .reveal-scale");

    if ("IntersectionObserver" in window) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: "0px 0px -40px 0px" }
        );

        revealEls.forEach((el) => revealObserver.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add("is-visible"));
    }

    /* ----------------------------------------------------------------------
       5. Program Keahlian Tabs & Quick Jump from Hero
       ---------------------------------------------------------------------- */
    const majorTabs = document.querySelectorAll(".major-tab");
    const majorPanels = document.querySelectorAll(".major-panel");
    const majorsPanelsWrap = document.getElementById("majorsPanels");
    const toggleAllBtn = document.getElementById("toggleAllMajors");
    const quickMajorTriggers = document.querySelectorAll("[data-target-major]");

    const activateMajor = (majorKey) => {
        majorsPanelsWrap?.classList.remove("show-all");
        if (toggleAllBtn) {
            toggleAllBtn.classList.remove("active");
            toggleAllBtn.textContent = "Tampilkan Semua Jurusan";
        }

        majorTabs.forEach((tab) => {
            const isMatch = tab.dataset.major === majorKey;
            tab.classList.toggle("active", isMatch);
            tab.setAttribute("aria-selected", String(isMatch));
        });

        majorPanels.forEach((panel) => {
            panel.classList.toggle("active", panel.id === `panel-${majorKey}`);
        });
    };

    majorTabs.forEach((tab) => {
        tab.addEventListener("click", () => {
            const key = tab.dataset.major;
            if (key) activateMajor(key);
        });
    });

    toggleAllBtn?.addEventListener("click", () => {
        const showingAll = majorsPanelsWrap?.classList.toggle("show-all");
        toggleAllBtn.classList.toggle("active", Boolean(showingAll));
        toggleAllBtn.textContent = showingAll
            ? "Tampilkan Satu per Satu"
            : "Tampilkan Semua Jurusan";
    });

    quickMajorTriggers.forEach((trigger) => {
        const goToMajor = () => {
            const key = trigger.dataset.targetMajor;
            if (!key) return;
            activateMajor(key);
            document.getElementById("jurusan")?.scrollIntoView({ behavior: "smooth" });
        };

        trigger.addEventListener("click", goToMajor);
        trigger.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                goToMajor();
            }
        });
    });

    /* ----------------------------------------------------------------------
       6. Galeri Filter & Modal Detail
       ---------------------------------------------------------------------- */
    const filterBtns = document.querySelectorAll(".filter-btn");
    const galleryItems = document.querySelectorAll(".gallery-item");
    const modal = document.getElementById("galleryModal");
    const modalClose = document.getElementById("modalClose");
    const modalImage = document.getElementById("modalImage");
    const modalIcon = document.getElementById("modalIcon");
    const modalTag = document.getElementById("modalTag");
    const modalTitle = document.getElementById("modalTitle");
    const modalDesc = document.getElementById("modalDesc");

    filterBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
            const filter = btn.dataset.filter;
            filterBtns.forEach((b) => b.classList.toggle("active", b === btn));

            galleryItems.forEach((item) => {
                const match = filter === "all" || item.dataset.category === filter;
                item.classList.toggle("hidden", !match);
                if (match) {
                    item.classList.add("is-visible");
                }
            });
        });
    });

    const openModal = (item) => {
        if (!modal) return;
        const imgSrc = item.dataset.image;
        if (modalImage && modalIcon) {
            if (imgSrc) {
                modalImage.src = imgSrc;
                modalImage.alt = item.dataset.title || "Dokumentasi atau Poster";
                modalImage.hidden = false;
                modalIcon.style.display = "none";
            } else {
                modalImage.hidden = true;
                modalImage.src = "";
                modalIcon.style.display = "";
                modalIcon.textContent = item.dataset.icon || "✨";
            }
        }
        modalTag.textContent = item.dataset.tag || "Dokumentasi";
        modalTitle.textContent = item.dataset.title || "Dokumentasi & Poster";
        modalDesc.textContent = item.dataset.desc || "";
        modal.classList.add("open");
    };

    const closeModal = () => {
        modal?.classList.remove("open");
    };

    galleryItems.forEach((item) => {
        if (item.classList.contains("gallery-video-item")) return;
        item.addEventListener("click", () => openModal(item));
        item.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                openModal(item);
            }
        });
    });

    modalClose?.addEventListener("click", closeModal);
    modal?.addEventListener("click", (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeModal();
    });

    /* ----------------------------------------------------------------------
       7. Toast & Contact Form
       ---------------------------------------------------------------------- */
    const contactForm = document.getElementById("contactForm");
    const toast = document.getElementById("toast");
    let toastTimer;

    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add("show");
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.remove("show");
        }, 4200);
    };

    const WHATSAPP_NUMBER = "6285774048128";

    contactForm?.addEventListener("submit", (e) => {
        e.preventDefault();
        const nama = document.getElementById("nama")?.value.trim() || "Calon Peserta Didik";
        const asal = document.getElementById("asal")?.value.trim() || "-";
        const jurusan = document.getElementById("minatJurusan")?.value || "SMK Prudent School";
        const pesan = document.getElementById("pesan")?.value.trim() || "-";

        const whatsappText = [
            "Halo SMK Prudent School, saya ingin bertanya:",
            "",
            `Nama: ${nama}`,
            `Asal Sekolah / Status: ${asal}`,
            `Minat Program Keahlian: ${jurusan}`,
            `Pesan: ${pesan}`,
        ].join("\n");

        const whatsappUrl = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(whatsappText)}`;
        window.open(whatsappUrl, "_blank", "noopener,noreferrer");

        showToast(`Terima kasih, ${nama}! Mengalihkan pesan ke WhatsApp (+62 857-7404-8128)...`);
        contactForm.reset();
    });

    /* ----------------------------------------------------------------------
       8. Interactive Background Particle Canvas
       ---------------------------------------------------------------------- */
    const canvas = document.getElementById("bgCanvas");
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (canvas && !prefersReducedMotion) {
        const ctx = canvas.getContext("2d");
        let width = (canvas.width = window.innerWidth);
        let height = (canvas.height = window.innerHeight);
        const mouse = { x: null, y: null };

        const particleCount = Math.min(60, Math.floor((width * height) / 24000));
        const particles = Array.from({ length: Math.max(24, particleCount) }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.45,
            vy: (Math.random() - 0.5) * 0.45,
            r: Math.random() * 2 + 1.2
        }));

        window.addEventListener("resize", () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        window.addEventListener(
            "mousemove",
            (e) => {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
            },
            { passive: true }
        );

        window.addEventListener("mouseleave", () => {
            mouse.x = null;
            mouse.y = null;
        });

        const draw = () => {
            const isLight = htmlEl.getAttribute("data-theme") === "light";
            const dotColor = isLight ? "rgba(79, 70, 229, 0.45)" : "rgba(129, 140, 248, 0.55)";
            const lineBase = isLight ? "79, 70, 229" : "56, 189, 248";

            ctx.clearRect(0, 0, width, height);

            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0 || p.x > width) p.vx *= -1;
                if (p.y < 0 || p.y > height) p.vy *= -1;

                if (mouse.x !== null && mouse.y !== null) {
                    const dx = mouse.x - p.x;
                    const dy = mouse.y - p.y;
                    const dist = Math.hypot(dx, dy);
                    if (dist < 140 && dist > 1) {
                        p.x -= (dx / dist) * 0.35;
                        p.y -= (dy / dist) * 0.35;
                    }
                }

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = dotColor;
                ctx.fill();

                for (let j = i + 1; j < particles.length; j++) {
                    const q = particles[j];
                    const dist = Math.hypot(p.x - q.x, p.y - q.y);
                    if (dist < 130) {
                        const alpha = (1 - dist / 130) * 0.25;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(q.x, q.y);
                        ctx.strokeStyle = `rgba(${lineBase}, ${alpha})`;
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }
            }

            requestAnimationFrame(draw);
        };

        draw();
    }

    /* ----------------------------------------------------------------------
       9. Video Keseharian di Perusahaan — Interactive Play & Equalizer
       ---------------------------------------------------------------------- */
    const companyVideo = document.getElementById("companyVideo");
    const videoFrameWrapper = document.getElementById("videoFrameWrapper");
    const videoPlayOverlay = document.getElementById("videoPlayOverlay");
    const videoToggleBtn = document.getElementById("videoToggleBtn");
    const videoToggleIcon = document.getElementById("videoToggleIcon");
    const videoToggleText = document.getElementById("videoToggleText");

    if (companyVideo && videoFrameWrapper) {
        const syncVideoState = () => {
            const playing = !companyVideo.paused && !companyVideo.ended;
            videoFrameWrapper.classList.toggle("is-playing", playing);
            if (videoToggleIcon) {
                videoToggleIcon.textContent = playing ? "⏸" : "▶";
            }
            if (videoToggleText) {
                videoToggleText.textContent = playing ? "Jeda Video" : "Putar Video";
            }
        };

        const toggleVideo = () => {
            if (companyVideo.paused || companyVideo.ended) {
                companyVideo.play().catch(() => {});
            } else {
                companyVideo.pause();
            }
        };

        videoPlayOverlay?.addEventListener("click", toggleVideo);
        videoToggleBtn?.addEventListener("click", toggleVideo);
        companyVideo.addEventListener("play", syncVideoState);
        companyVideo.addEventListener("pause", syncVideoState);
        companyVideo.addEventListener("ended", syncVideoState);
    }

    /* ----------------------------------------------------------------------
       10. Perusahaan Subnav & Inventaris HP Search Filter
       ---------------------------------------------------------------------- */
    const subnavPills = document.querySelectorAll(".subnav-pill");
    subnavPills.forEach((pill) => {
        pill.addEventListener("click", () => {
            subnavPills.forEach((p) => p.classList.toggle("active", p === pill));
        });
    });

    const aboutPills = document.querySelectorAll(".about-pill");
    aboutPills.forEach((pill) => {
        pill.addEventListener("click", () => {
            aboutPills.forEach((p) => p.classList.toggle("active", p === pill));
        });
    });

    const inventarisSearch = document.getElementById("inventarisSearch");
    const inventarisRows = document.querySelectorAll("#inventarisTable tbody tr");

    inventarisSearch?.addEventListener("input", () => {
        const query = inventarisSearch.value.trim().toLowerCase();
        inventarisRows.forEach((row) => {
            const text = row.textContent?.toLowerCase() || "";
            row.style.display = text.includes(query) ? "" : "none";
        });
    });
})();
