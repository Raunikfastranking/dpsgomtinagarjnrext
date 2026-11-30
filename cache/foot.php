<script src="assets/js/tailwindcss.js"></script>
<link rel="stylesheet" href="assets/css/cms-content.css">
<link rel="stylesheet" href="assets/css/dps-page-chrome.css">
<script>
(function () {
  function dpsApplyPageChromeClasses() {
    document.querySelectorAll('.brud-image, .comman-banner').forEach(function (el) {
      el.classList.add('dps-page-hero');
    });
    document.querySelectorAll('[aria-label="Breadcrumb"]').forEach(function (el) {
      el.classList.add('dps-page-breadcrumb');
      el.classList.remove('m-5');
      el.querySelectorAll('a').forEach(function (a) {
        a.classList.add('dps-breadcrumb-link');
        a.style.textDecoration = 'none';
      });
    });
  }

  function dpsApplyCmsContentClasses() {
  var skipRoot = 'nav, header, footer, .NavMenu, .inline-flex, .cms-content, .cms-heading';
  document.querySelectorAll('.main div, .cms-page-sections div').forEach(function (el) {
    if (el.closest(skipRoot)) return;
    if (el.classList.contains('cms-content')) return;
    if (!el.querySelector('ul, ol, table, .MsoNormal, p strong, h1, h2, h3, h4')) return;
    if (!el.querySelector(':scope > ul, :scope > ol, :scope > p, :scope > table, :scope > h1, :scope > h2, :scope > h3, :scope > div > ul')) return;
    el.classList.add('cms-content', 'text-content', 'cms-content--left');
  });
}

  function dpsRevealAfterTailwind() {
    document.documentElement.classList.remove('dps-tw-pending');
    document.documentElement.classList.add('dps-tw-ready');
  }
  requestAnimationFrame(function () {
    requestAnimationFrame(function () {
      dpsApplyPageChromeClasses();
      dpsApplyCmsContentClasses();
      dpsRevealAfterTailwind();
    });
  });
})();
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.6.0/glide.min.js" crossorigin="anonymous" referrerpolicy="no-referrer" defer></script>
<script src="assets/js/wind.js" defer></script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const scrollBtn = document.getElementById("scroll");
    if (!scrollBtn) return;

    window.addEventListener("scroll", function() {
      if (window.scrollY > 100) {
        scrollBtn.style.display = "block";
      } else {
        scrollBtn.style.display = "none";
      }
    });

    scrollBtn.addEventListener("click", function() {
      setTimeout(function() {
        window.scrollTo({
          top: 0,
          behavior: "smooth"
        });
      }, 500); // 500ms delay
    });
  });
</script>

<!-- Global Form Logic -->
<script>
(function() {
    const SCHOOL_ID   = 1;
    const BRANCH_ID   = 4;
    const BOARDS_URL  = 'proxy/boards-proxy';
    const GRADES_BASE = 'proxy/selected-grades-proxy';
    const BASE_URL    = "<?= rtrim((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'], '/') ?>";

    let apiLoaded = false;

    // ── Open Popup (Global) ──────────────────────────────────
    function openPopup() {
        const popup = document.getElementById("popupForm");
        popup?.classList.remove("hidden");

        if (typeof window.initEeEnquiryWidget === "function") {
            window.initEeEnquiryWidget();
        } else {
            let tries = 0;
            const wait = setInterval(function() {
                tries++;
                if (typeof window.initEeEnquiryWidget === "function") {
                    clearInterval(wait);
                    window.initEeEnquiryWidget();
                } else if (tries > 50) {
                    clearInterval(wait);
                }
            }, 200);
        }
    }

    function closePopup() {
        document.getElementById("popupForm")?.classList.add("hidden");
    }

    // ── Load Boards ───────────────────────
    async function loadBoards() {
        const boardSelect = document.getElementById("eboard");
        if (!boardSelect) return;

        boardSelect.innerHTML = '<option value="" disabled selected>Loading boards...</option>';

        try {
            const res = await fetch(BOARDS_URL);
            if (!res.ok) throw new Error(`Boards API: ${res.status}`);

            const result = await res.json();
            console.log("Boards API result:", result);

            boardSelect.innerHTML = '<option value="" disabled selected>Select Board / Curriculum</option>';

            let boards = [];
            if (result?.status === true && Array.isArray(result.data)) {
                boards = result.data;
            } else if (Array.isArray(result)) {
                boards = result;
            }

            if (boards.length === 0) {
                boardSelect.innerHTML += '<option disabled>No boards available</option>';
            } else {
                boards.forEach(item => {
                    const opt = document.createElement("option");
                    opt.value = item.id || item.board_id || "";
                    opt.textContent = item.board_name || item.name || "Unknown Board";
                    if (opt.value) boardSelect.appendChild(opt);
                });
            }
        } catch (err) {
            console.error("Failed to load boards:", err);
            boardSelect.innerHTML = `
                <option value="" disabled selected>Error loading boards</option>
                <option value="1">CBSE Board</option>
                <option value="2">Cambridge</option>
            `;
        }
    }

    function resetGrade() {
        const gradeSelect = document.getElementById("egrade");
        if (gradeSelect) {
            gradeSelect.innerHTML = '<option value="" disabled selected>Select Grade / Class</option>';
            gradeSelect.disabled = true;
        }
        document.getElementById("classError")?.classList.add("hidden");
    }

    // ==================== UPDATED: SORTED GRADE LOADING ====================
    async function loadGrades(boardId) {
        const gradeSelect = document.getElementById("egrade");
        if (!boardId || !gradeSelect) return;

        gradeSelect.disabled = true;
        gradeSelect.innerHTML = '<option value="" disabled selected>Loading grades...</option>';

        try {
            const url = `${GRADES_BASE}?board=${encodeURIComponent(boardId)}`;
            const res = await fetch(url);
            if (!res.ok) throw new Error(`Grades API: ${res.status}`);

            const result = await res.json();
            console.log("Grades API result:", result);

            gradeSelect.innerHTML = '<option value="" disabled selected>Select Grade / Class</option>';

            let grades = [];
            if (result?.status === "success" && Array.isArray(result.data)) {
                grades = result.data;
            } else if (result?.status === true && Array.isArray(result.data)) {
                grades = result.data;
            } else if (Array.isArray(result)) {
                grades = result;
            }

            // --- Custom sorting for DPS Gomtinagar popup form ---
            const gradeOrder = ['P.G', 'Nursery', 'Prep', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
            grades.sort((a, b) => {
                const nameA = a.grades || a.grade_name || a.grade || a.name || a.class_name || "";
                const nameB = b.grades || b.grade_name || b.grade || b.name || b.class_name || "";
                const indexA = gradeOrder.indexOf(nameA);
                const indexB = gradeOrder.indexOf(nameB);
                // Put grades not in the order list at the end
                return (indexA === -1 ? 999 : indexA) - (indexB === -1 ? 999 : indexB);
            });
            // --- end sorting ---

            grades.forEach(item => {
                const opt = document.createElement("option");
                opt.value = item.id || item.grade_id || item.class_id || "";
                opt.textContent = item.grades || item.grade_name || item.grade || item.name || item.class_name || "Unknown";
                if (opt.value) gradeSelect.appendChild(opt);
            });

            if (grades.length === 0) {
                gradeSelect.innerHTML += '<option disabled>No grades available</option>';
            }
            gradeSelect.disabled = false;
        } catch (err) {
            console.error("Failed to load grades:", err);
            gradeSelect.innerHTML = '<option value="" disabled>Error loading grades</option>';
        }
    }

    // ── Document Setup ───────────────────────────────────────
    document.addEventListener("DOMContentLoaded", function () {
        const form        = document.getElementById("enquiryForm");
        const boardSelect = document.getElementById("eboard");
        const gradeSelect = document.getElementById("egrade");

        // Open/Close bindings
        document.getElementById("openPopupDesktop")?.addEventListener("click", (e) => { e.preventDefault(); openPopup(); });
        document.getElementById("openPopupMobile")?.addEventListener("click", (e) => { e.preventDefault(); openPopup(); });
        document.getElementById("closePopup")?.addEventListener("click", closePopup);

        // Widget injects its thank-you dialog (div.jquery-modal) into <body> on
        // successful submit — hide the enquiry popup behind it when that happens.
        new MutationObserver(() => {
            if (document.querySelector("div.jquery-modal")) closePopup();
        }).observe(document.body, { childList: true });

        // Dependent dropdown
        boardSelect?.addEventListener("change", () => {
            const boardId = boardSelect.value.trim();
            resetGrade();
            if (boardId) loadGrades(boardId);
            document.getElementById("boardError")?.classList.add("hidden");
        });

        gradeSelect?.addEventListener("change", () => {
            document.getElementById("classError")?.classList.add("hidden");
        });

        // Validation keys
        const val = {
            name:    v => /^[A-Za-z\s]+$/.test(v),
            mobile:  v => /^[6-9]\d{9}$/.test(v),
            email:   v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),
            pincode: v => /^[1-9][0-9]{5}$/.test(v)
        };

        // Form Submit
        form?.addEventListener("submit", async e => {
            e.preventDefault();
            const v = {
                session: document.getElementById("esession")?.value?.trim() || "",
                board:   boardSelect?.value?.trim()   || "",
                //grade:   gradeSelect?.value?.trim()   || "",
                grade:   gradeSelect?.options[gradeSelect.selectedIndex]?.text?.trim() || "",
                student: document.getElementById("estudent_name")?.value?.trim() || "",
                parent:  document.getElementById("eparent_name")?.value?.trim()  || "",
                mobile:  document.getElementById("emobile")?.value?.trim()     || "",
                email:   document.getElementById("eemail")?.value?.trim()      || "",
                city:    document.getElementById("ecity")?.value?.trim()       || "",
                pincode: document.getElementById("epincode")?.value?.trim()    || "",
                source:  sessionStorage.getItem("leadSource") || "Website"
            };

            let isValid = true;
            if (!val.name(v.student))    { document.getElementById("student-error")?.classList.remove("hidden"); isValid = false; }
            if (!val.name(v.parent))     { document.getElementById("parent-error")?.classList.remove("hidden");  isValid = false; }
            if (!val.mobile(v.mobile))   { document.getElementById("mobile-error")?.classList.remove("hidden");  isValid = false; }
            if (!val.email(v.email))     { document.getElementById("email-error")?.classList.remove("hidden");   isValid = false; }
            if (!val.pincode(v.pincode)) { document.getElementById("pincode-error")?.classList.remove("hidden"); isValid = false; }
            if (!v.board)                { document.getElementById("boardError")?.classList.remove("hidden");    isValid = false; }
            if (!v.grade)                { document.getElementById("classError")?.classList.remove("hidden");    isValid = false; }
            if (!v.city)                 { document.getElementById("city-error")?.classList.remove("hidden");    isValid = false; }

            if (!isValid) return;

            const btn = document.getElementById("submitBtn");
            btn.disabled = true;
            btn.textContent = "Submitting...";

            try {
                const res = await fetch(`${BASE_URL}/proxy/admission-proxy`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        session: v.session,
                        board: v.board,
                        grade: v.grade,
                        name: v.student,
                        parent_name: v.parent,
                        phone: v.mobile,
                        email: v.email,
                        city: v.city,
                        pincode: v.pincode,
                        source: v.source,
                        source_type: "Website",
                        enquiry_type: "Digital",
                        message: "This Message From DPS Bareilly Website",
                        subject: "Admission Enquiry",
                        branch_id: 4,
                        school_id: 1,
                        language_id: 1
                    })
                });

                if (!res.ok) throw new Error("Submit failed");

                document.getElementById("esuccessPopup")?.classList.remove("hidden");
                closePopup();
                setTimeout(() => document.getElementById("esuccessPopup")?.classList.add("hidden"), 20000);

                form.reset();
                sessionStorage.removeItem("leadSource");
            } catch (err) {
                console.error("Submit error:", err);
                alert("Submission error. Please try again.");
            } finally {
                btn.disabled = false;
                btn.textContent = "Submit";
            }
        });
    });
})();
</script>

<!-- Custom City Dropdown -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".customSelect").forEach(w => {
        const s = w.querySelector("select");
        const d = w.querySelector(".selected-text");
        const dd = w.querySelector("div.absolute");
        const inp = dd?.querySelector("input");
        const ul = dd?.querySelector("ul");

        if (!s || !d || !dd || !ul) return;

        function render(f = "") {
            ul.innerHTML = "";
            [...s.options].forEach(o => {
                if (o.value && o.text.toLowerCase().includes(f.toLowerCase())) {
                    const li = document.createElement("li");
                    li.textContent = o.text;
                    li.dataset.value = o.value;
                    li.className = "p-2 hover:bg-gray-100 cursor-pointer";
                    ul.appendChild(li);
                }
            });
        }

        d.parentElement.onclick = () => {
            dd.classList.toggle("hidden");
            inp.value = "";
            render();
            inp.focus();
        };

        inp.oninput = () => render(inp.value);

        ul.onclick = e => {
            if (e.target.tagName === "LI") {
                s.value = e.target.dataset.value;
                d.textContent = e.target.textContent;
                dd.classList.add("hidden");
                document.getElementById("city-error")?.classList.add("hidden");
            }
        };

        document.onclick = e => {
            if (!w.contains(e.target)) dd.classList.add("hidden");
        };
    });
});
</script>

<!-- Lead Source -->
<script>
    (function() {
      const getParam = name => new URLSearchParams(window.location.search).get(name);
      let source = getParam("utm_source") || document.referrer || "";
      const src = source.toLowerCase();

      if (!source) source = "Website";
      else if (src.includes("google")) source = "Google-Ads by Agency";
      else if (src.includes("facebook") || src.includes("meta")) source = "Facebook by Agency";
      else if (src.includes("instagram") || src.includes("ig")) source = "Instagram by Agency";
      else source = "Others";

      if (!sessionStorage.getItem("leadSource")) {
        sessionStorage.setItem("leadSource", source);
      }
    })();
</script>

<!-- Reset Form on Close -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const popup = document.getElementById("popupForm");
    if (!popup) return;

    function fullResetPopupForm() {
        const form = document.getElementById("enquiryForm");
        if (!form) return;

        form.reset();
        const cityText = document.querySelector(".selected-text");
        if (cityText) cityText.textContent = "Select City";

        const btn = document.getElementById("submitBtn");
        if (btn) { btn.disabled = false; btn.textContent = "Submit"; }

        document.querySelectorAll("#student-error, #parent-error, #mobile-error, #email-error, #pincode-error, #city-error, #classError, #boardError, #checkboxError")
            .forEach(el => el.classList.add("hidden"));
    }

    new MutationObserver(() => {
        if (popup.classList.contains("hidden")) {
            fullResetPopupForm();
        }
    }).observe(popup, { attributes: true, attributeFilter: ["class"] });
});
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.dps-menu-toggle').forEach(function(toggle) {
      toggle.addEventListener('click', function() {
        const submenu = this.nextElementSibling;
        if (submenu && submenu.classList.contains('dps-menu-open')) {
          submenu.classList.toggle('hidden-menu');
        }
      });
    });

    document.querySelectorAll('.dps2').forEach(function(toggle) {
      toggle.addEventListener('click', function() {
        const submenu = this.nextElementSibling;
        if (submenu && submenu.classList.contains('dps-menu-openss')) {
          submenu.classList.toggle('hidden-menu');
        }
      });
    });

    document.querySelectorAll('.dps3').forEach(function(toggle) {
      toggle.addEventListener('click', function() {
        const submenu = this.nextElementSibling;
        if (submenu && submenu.classList.contains('dps-menu-opensss')) {
          submenu.classList.toggle('hidden-menu');
        }
      });
    });

  });
</script>
