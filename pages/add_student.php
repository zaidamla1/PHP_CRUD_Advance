<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>modern · register</title>
  <!-- Tailwind via CDN + base layer -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Font (Inter + space grotesk) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- Font Awesome 6 (free icons) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * { font-family: 'Inter', 'Space Grotesk', sans-serif; }
    body {
      background: linear-gradient(145deg, #f7f0fc 0%, #e9def5 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
      padding: 1.5rem;
    }
    /* modern glassmorphism card */
    .glass-card {
      background: rgba(255, 255, 255, 0.70);
      backdrop-filter: blur(12px) saturate(180%);
      -webkit-backdrop-filter: blur(12px) saturate(180%);
      border: 1px solid rgba(255, 255, 255, 0.5);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.3) inset;
      border-radius: 2.5rem;
      transition: all 0.2s ease;
    }
    /* custom focus & ring */
    .input-fancy {
      transition: all 0.2s ease;
      background: rgba(255,255,255,0.6);
      border: 1px solid rgba(209, 193, 224, 0.5);
    }
    .input-fancy:focus {
      border-color: #a78bfa;
      box-shadow: 0 0 0 4px rgba(167, 139, 250, 0.25);
      background: white;
      transform: scale(1.01);
    }
    .radio-check-custom {
      accent-color: #7c3aed;
    }
    .btn-primary {
      background: linear-gradient(135deg, #7c3aed, #6d28d9);
      transition: all 0.25s ease;
      box-shadow: 0 8px 18px -6px rgba(124, 58, 237, 0.4);
    }
    .btn-primary:hover {
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 16px 28px -8px rgba(124, 58, 237, 0.5);
      background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }
    .btn-primary:active { transform: scale(0.97); }
    /* label icon spacing */
    .icon-label i { width: 1.4rem; color: #6d28d9; }
    .form-group { margin-bottom: 1.5rem; }
    /* gsap will animate these */
    .anim-group {
      opacity: 1;
      transform: translateY(0px);
    }
    .anim-group.delayed {
      transition: none;
    }
    /* custom dropdown arrow */
    select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236d28d9' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 1rem center;
      background-size: 1.2rem;
      padding-right: 2.8rem;
    }
    /* icon inside inputs */
    .input-icon-wrap {
      position: relative;
    }
    .input-icon-wrap i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #7c3aed;
      font-size: 1.1rem;
      opacity: 0.7;
      pointer-events: none;
    }
    .input-icon-wrap input,
    .input-icon-wrap select {
      padding-left: 2.8rem;
    }
    /* gender & skills inline */
    .inline-group {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem 2.5rem;
      align-items: center;
    }
    .inline-group label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
      font-weight: 500;
      color: #2d1b4b;
    }
    .inline-group input[type="radio"],
    .inline-group input[type="checkbox"] {
      width: 1.2rem;
      height: 1.2rem;
      accent-color: #7c3aed;
      cursor: pointer;
    }
    .chip {
      background: #f3edfb;
      padding: 0.4rem 1rem 0.4rem 1.2rem;
      border-radius: 40px;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      border: 1px solid #dcc8f0;
    }
  </style>
</head>
<body>

<div class="w-full max-w-3xl mx-auto glass-card p-8 md:p-10 lg:p-12" id="registerCard">
  <!-- header with trending icon -->
  <div class="flex items-center gap-3 mb-6">
    <div class="bg-gradient-to-br from-purple-500 to-indigo-600 p-3 rounded-2xl shadow-lg shadow-purple-200/60">
      <i class="fas fa-pen-to-square text-white text-2xl"></i>
    </div>
    <div>
      <h2 class="text-3xl font-bold tracking-tight text-[#1e102b] flex items-center gap-2">
        create account
        <span class="text-sm font-medium bg-purple-100 text-purple-700 px-3 py-1 rounded-full ml-2">✨ beta</span>
      </h2>
      <p class="text-purple-800/60 text-sm font-medium -mt-0.5 flex items-center gap-1">
        <i class="fas fa-arrow-right text-purple-400 text-xs"></i> join the community
      </p>
    </div>
  </div>

  <!-- form -->
  <form id="registerForm" action="insert_student.php" method="POST" class="space-y-5 mt-2" >
    <!-- 1. Name -->
    <div class="form-group anim-group" id="anim1">
      <label class="block text-sm font-semibold text-[#2d1b4b] icon-label flex items-center gap-2 mb-1.5">
        <i class="fas fa-user-circle"></i> Full Name
      </label>
      <div class="input-icon-wrap">
        <i class="fas fa-user"></i>
        <input type="text" id="fullName" name="name" placeholder="e.g. Alex Rivera" 
               class="w-full input-fancy rounded-2xl py-3.5 px-5 pl-11 text-[#1e102b] font-medium outline-none transition-all" required>
      </div>
    </div>

    <!-- 2. Email -->
    <div class="form-group anim-group" id="anim2">
      <label class="block text-sm font-semibold text-[#2d1b4b] icon-label flex items-center gap-2 mb-1.5">
        <i class="fas fa-envelope"></i> Email
      </label>
      <div class="input-icon-wrap">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" id="email" placeholder="hello@domain.com" 
               class="w-full input-fancy rounded-2xl py-3.5 px-5 pl-11 text-[#1e102b] font-medium outline-none transition-all" required>
      </div>
    </div>

    <!-- 3. Gender (radio) -->
    <div class="form-group anim-group" id="anim3">
      <label class="block text-sm font-semibold text-[#2d1b4b] icon-label flex items-center gap-2 mb-2">
        <i class="fas fa-venus-mars"></i> Gender
      </label>
      <div class="inline-group bg-white/40 p-3 rounded-2xl border border-white/50">
        <label class="radio-check-custom">
          <input type="radio" name="gender" value="female" checked> <i class="fas fa-venus text-pink-500"></i> Female
        </label>
        <label>
          <input type="radio" name="gender" value="male"> <i class="fas fa-mars text-blue-500"></i> Male
        </label>
        <label>
          <input type="radio" name="gender" value="prefer-not"> <i class="fas fa-circle-half-stroke text-gray-400"></i> Prefer not
        </label>
      </div>
    </div>

    <!-- 4. Skills (checkbox) -->
    <div class="form-group anim-group" id="anim4">
      <label class="block text-sm font-semibold text-[#2d1b4b] icon-label flex items-center gap-2 mb-2">
        <i class="fas fa-code"></i> Skills
      </label>
      <div class="inline-group bg-white/40 p-3 rounded-2xl border border-white/50 flex-wrap">
        <label><input type="checkbox" name="skills[]" value="html" checked> <i class="fab fa-html5 text-orange-500"></i> HTML</label>
        <label><input type="checkbox" name="skills[]" value="css"> <i class="fab fa-css3-alt text-blue-500"></i> CSS</label>
        <label><input type="checkbox" name="skills[]" value="js"> <i class="fab fa-js text-yellow-500"></i> JavaScript</label>
        <label><input type="checkbox" name="skills[]" value="react"> <i class="fab fa-react text-cyan-400"></i> React</label>
        <label><input type="checkbox" name="skills[]" value="uiux"> <i class="fas fa-pen-fancy text-purple-400"></i> UI/UX</label>
      </div>
    </div>

    <!-- 5. City (dropdown) -->
    <div class="form-group anim-group" id="anim5">
      <label class="block text-sm font-semibold text-[#2d1b4b] icon-label flex items-center gap-2 mb-1.5">
        <i class="fas fa-city"></i> City
      </label>
      <div class="input-icon-wrap">
        <i class="fas fa-location-dot"></i>
        <select id="city" name="city" class="w-full input-fancy rounded-2xl py-3.5 px-5 pl-11 text-[#1e102b] font-medium outline-none transition-all cursor-pointer">
          <option value="london">🌧️ London</option>
          <option value="berlin" selected>🌆 Berlin</option>
          <option value="tokyo">🗼 Tokyo</option>
          <option value="nyc">🗽 New York</option>
          <option value="sydney">☀️ Sydney</option>
          <option value="mumbai">🏙️ Mumbai</option>
        </select>
      </div>
    </div>

    <!-- 6. Date of birth -->
    <div class="form-group anim-group" id="anim6">
      <label class="block text-sm font-semibold text-[#2d1b4b] icon-label flex items-center gap-2 mb-1.5">
        <i class="fas fa-cake-candles"></i> Date of Birth
      </label>
      <div class="input-icon-wrap">
        <i class="fas fa-calendar-day"></i>
        <input type="date" name="dob" id="dob" value="2000-01-01" 
               class="w-full input-fancy rounded-2xl py-3.5 px-5 pl-11 text-[#1e102b] font-medium outline-none transition-all">
      </div>
    </div>

    <!-- submit + reset -->
    <div class="flex flex-wrap items-center justify-between gap-4 pt-3 anim-group" id="anim7">
      <button type="submit" class="btn-primary text-white font-semibold px-8 py-3.5 rounded-2xl flex items-center gap-3 transition-all">
        <i class="fas fa-arrow-right-to-bracket"></i> Register
      </button>
      <button type="reset" class="text-purple-700/70 hover:text-purple-800 text-sm font-medium flex items-center gap-2 bg-white/50 px-5 py-2.5 rounded-full border border-purple-200/50 transition-all hover:bg-white">
        <i class="fas fa-rotate-left"></i> Reset
      </button>
      <span class="text-xs text-purple-400/70 flex items-center gap-1"><i class="fas fa-shield-alt"></i> secure</span>
    </div>

    <!-- dummy success message (hidden) -->
    <div id="formFeedback" class="mt-3 text-sm font-medium text-center hidden"></div>
  </form>
</div>

<!-- GSAP + form handling -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script>
  (function() {
    // ----- GSAP animations -----
    gsap.from(".anim-group", {
      duration: 0.9,
      opacity: 0,
      y: 32,
      stagger: 0.08,
      ease: "power3.out",
      clearProps: "opacity,transform"
    });

    // extra micro-interaction: label icons pulse
    gsap.utils.toArray(".icon-label i").forEach((icon, i) => {
      gsap.from(icon, {
        scale: 0.6,
        opacity: 0,
        duration: 0.6,
        delay: 0.3 + i * 0.06,
        ease: "back.out(1.7)"
      });
    });

    // gentle floating on card (subtle)
    gsap.to("#registerCard", {
      y: -6,
      duration: 3.5,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut"
    });

    // ----- form handling (demo) -----
    const form = document.getElementById('registerForm');
    const feedback = document.getElementById('formFeedback');

    form.addEventListener('submit', function(e) {
      e.preventDefault();

      // gather values (just for demo)
      const name = document.getElementById('fullName').value.trim();
      const email = document.getElementById('email').value.trim();
      const gender = document.querySelector('input[name="gender"]:checked')?.value || 'not specified';
      const skills = [...document.querySelectorAll('input[type="checkbox"]:checked')].map(cb => cb.value);
      const city = document.getElementById('city').value;
      const dob = document.getElementById('dob').value;

      // simple validation
      if (!name || !email) {
        feedback.classList.remove('hidden', 'text-green-600', 'bg-green-50');
        feedback.classList.add('text-red-600', 'bg-red-50/70', 'p-3', 'rounded-2xl', 'border', 'border-red-200');
        feedback.innerHTML = `<i class="fas fa-circle-exclamation mr-2"></i> Name and email are required.`;
        feedback.classList.remove('hidden');
        // shake animation
        gsap.fromTo(feedback, { x: -8, opacity: 0.7 }, { x: 0, duration: 0.3, ease: "power2.out" });
        return;
      }

      // success (mock)
      feedback.classList.remove('hidden', 'text-red-600', 'bg-red-50/70', 'border-red-200');
      feedback.classList.add('text-green-700', 'bg-green-50/80', 'p-3', 'rounded-2xl', 'border', 'border-green-200');
      feedback.innerHTML = `
        <i class="fas fa-check-circle mr-2 text-green-500"></i> 
        Welcome, ${name}! (${gender}, ${skills.join(', ') || 'no skills'}, ${city}, ${dob})
      `;
      // micro celebration
      gsap.fromTo(feedback, { scale: 0.96, opacity: 0.5 }, { scale: 1, opacity: 1, duration: 0.4, ease: "back.out(1.2)" });
    });

    // reset feedback on reset
    form.addEventListener('reset', function() {
      feedback.classList.add('hidden');
      // reset any custom style 
      feedback.className = 'mt-3 text-sm font-medium text-center hidden';
    });

    // extra: reset also clears feedback if user types
    document.querySelectorAll('input, select').forEach(el => {
      el.addEventListener('input', () => {
        if (!feedback.classList.contains('hidden')) {
          feedback.classList.add('hidden');
        }
      });
    });

  })();
</script> -->
</body>
</html>