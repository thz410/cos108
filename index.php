<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="./output.css" rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
      integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <title>BUC-Home</title>
  </head>
  <body>
    <!-- Header Start -->
    <header
      class="px-6 h-16 bg-white flex items-center border-b border-slate-200"
    >
      <!-- Navigation Start  -->
      <nav class="flex w-full">
        <div class="flex gap-3">
          <span><i class="fa-solid fa-graduation-cap text-[32px]"></i></span>
          <h1 class="font-bold text-xl flex items-center lg:text-2xl">
            British United College
          </h1>
        </div>

        <div
          class="hidden md:flex flex-1 justify-end items-center gap-2 pr-2 font-medium text-slate-600 lg:gap-4 lg:text-xl *:hover:text-blue-700"
        >
          <a href="home.html">Home</a>
          <a href="#about">About</a>
          <a href="#club">Clubs & Activities</a>
          <a href="#contact">Contact</a>
          <a href="login.html">Admin</a>
        </div>
      </nav>
      <!-- Navigation End  -->
    </header>
    <!-- Header End -->

    <!-- Main Start -->
    <main>
      <!-- Section-1 Start  -->
      <section class="px-6 py-20 bg-gradient-to-b from-white to-slate-50">
        <div class="text-center">
          <h1 class="font-bold text-4xl mb-8 md:text-6xl">
            Welcome to <span class="text-primary">British United College</span>
          </h1>
          <p class="mb-8 md:text-xl">
            Empowering minds, building futures. Join our vibrant academic
            community where excellence meets opportunity.
          </p>
          <div
            class="space-y-3 text-sm font-medium flex flex-col md:text-base md:flex-row md:space-x-3 md:space-y-0 md:justify-center"
          >
            <button class="py-3 px-8 bg-primary rounded-md text-white">
              Explore Programs
            </button>
            <button class="border py-3 px-8 rounded-md text-primary">
              Join a Club
            </button>
          </div>
        </div>
      </section>
      <!-- Section-1 End  -->

      <!-- Section-2 Start  -->
      <section class="px-6 py-20 text-center bg-white" id="about">
        <h1 class="font-bold text-3xl mb-4">About Our College</h1>
        <p class="mb-10 md:text-xl">
          Established in 1965, British United College has been a beacon of
          academic excellence for over 50 years.
        </p>

        <!-- About Card -->
        <div
          class="grid grid-cols-1 gap-5 md:grid-cols-3 *:hover:shadow-lg transition-shadow"
        >
          <div class="border border-slate-200 p-6 rounded-md">
            <span
              ><i class="fa-solid fa-book-open text-4xl mx-3 mb-4"></i
            ></span>
            <h1 class="text-2xl font-semibold mt-1.5 mb-4">
              Academic Excellence
            </h1>
            <p class="mt-1.5">
              World-class faculty and cutting-edge research facilities ensure
              our students receive the finest education.
            </p>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <span
              ><i
                class="fa-solid fa-user-group text-emerald-600 text-4xl mx-3 mb-4"
              ></i
            ></span>
            <h1 class="text-2xl font-semibold mt-1.5 mb-4">
              Vibrant Community
            </h1>
            <p class="mt-1.5">
              Join over 15,000 students from around the world in our diverse and
              inclusive campus community.
            </p>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <span
              ><i
                class="fa-solid fa-trophy text-amber-600 text-4xl mx-3 mb-4"
              ></i
            ></span>
            <h1 class="text-2xl font-semibold mt-1.5 mb-4">Student Success</h1>
            <p class="mt-1.5">
              95% graduate employment rate and countless success stories from
              our accomplished alumni network.
            </p>
          </div>
        </div>
      </section>
      <!-- Section-2 End  -->

      <!-- Section-3 Start  -->
      <section class="px-6 py-20 text-center bg-slate-50" id="club">
        <h1 class="font-bold text-3xl mb-4">Student Clubs & Activities</h1>
        <p class="mb-10 md:text-xl">
          Discover your passion and connect with like-minded students through
          our diverse range of clubs and activities.
        </p>
        <!-- About Card -->
        <div
          class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4 *:hover:shadow-lg transition-shadow mb-8"
        >
          <div class="border border-slate-200 p-6 rounded-md flex flex-col">
            <div>
              <span
                ><i
                  class="fa-solid fa-music text-4xl mx-3 mb-4 text-purple-600"
                ></i
              ></span>
              <h1 class="text-2xl font-semibold mt-1.5 mb-4">Music Society</h1>
            </div>
            <p class="mt-1.5 mb-3 flex-1">
              Express yourself through various musical genres and performances.
            </p>
            <p
              class="text-xs font-bold px-2.5 py-0.5 w-full bg-slate-200 rounded-4xl"
            >
              50+ Members
            </p>
          </div>

          <div class="border border-slate-200 p-6 rounded-md flex flex-col">
            <div>
              <span
                ><i
                  class="fa-solid fa-bolt text-4xl mx-3 mb-4 text-emerald-600"
                ></i
              ></span>
              <h1 class="text-2xl font-semibold mt-1.5 mb-4">Tennis Club</h1>
            </div>
            <p class="mt-1.5 mb-3 flex-1">
              Improve your game and compete in inter-university tournaments.
            </p>
            <p
              class="text-xs font-bold px-2.5 py-0.5 w-full bg-slate-200 rounded-4xl"
            >
              35+ Members
            </p>
          </div>

          <div class="border border-slate-200 p-6 rounded-md flex flex-col">
            <div>
              <span
                ><i
                  class="fa-solid fa-trophy text-amber-600 text-4xl mx-3 mb-4"
                ></i
              ></span>
              <h1 class="text-2xl font-semibold mt-1.5 mb-4">Football Club</h1>
            </div>
            <p class="mt-1.5 mb-3 flex-1">
              Join our championship-winning team and showcase your skills.
            </p>
            <p
              class="text-xs font-bold px-2.5 py-0.5 w-full bg-slate-200 rounded-4xl"
            >
              80+ Members
            </p>
          </div>

          <div class="border border-slate-200 p-6 rounded-md flex flex-col">
            <div>
              <span
                ><i class="fa-solid fa-book-open text-4xl mx-3 mb-4"></i
              ></span>
              <h1 class="text-2xl font-semibold mt-1.5 mb-4">Debate Society</h1>
            </div>
            <p class="mt-1.5 mb-3 flex-1">
              Sharpen your public speaking and critical thinking skills.
            </p>
            <p
              class="text-xs font-bold px-2.5 py-0.5 w-full bg-slate-200 rounded-4xl"
            >
              25+ Members
            </p>
          </div>
        </div>
        <a href="clubs-register.html" class="py-3 px-8 bg-emerald-600 rounded-md text-white">
          View All Clubs & Register
        </a>
      </section>
      <!-- Section-3 End  -->

      <!-- Section-4 Start  -->
      <section class="px-6 py-20 text-center bg-white" id="contact">
        <h1 class="font-bold text-3xl mb-4">Contact Us</h1>
        <p class="mb-10 md:text-xl">
          Get in touch with us for any inquiries or support.
        </p>

        <!-- About Card -->
        <div
          class="grid grid-cols-1 gap-5 md:grid-cols-3 *:hover:shadow-lg transition-shadow"
        >
          <div class="border border-slate-200 p-6 rounded-md">
            <span
              ><i class="fa-solid fa-location-dot text-4xl mx-3 mb-4"></i
            ></span>
            <h1 class="text-2xl font-semibold mt-1.5 mb-4">
              Academic Excellence
            </h1>
            <p class="mt-1.5">
              World-class faculty and cutting-edge research facilities ensure
              our students receive the finest education.
            </p>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <span
              ><i
                class="fa-solid fa-phone text-emerald-600 text-4xl mx-3 mb-4"
              ></i
            ></span>
            <h1 class="text-2xl font-semibold mt-1.5 mb-4">
              Vibrant Community
            </h1>
            <p class="mt-1.5">
              Join over 15,000 students from around the world in our diverse and
              inclusive campus community.
            </p>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <span
              ><i
                class="fa-solid fa-envelope text-purple-600 text-4xl mx-3 mb-4"
              ></i
            ></span>
            <h1 class="text-2xl font-semibold mt-1.5 mb-4">Student Success</h1>
            <p class="mt-1.5">
              95% graduate employment rate and countless success stories from
              our accomplished alumni network.
            </p>
          </div>
        </div>
      </section>
      <!-- Section-4 End  -->
    </main>
    <!-- Main End  -->

    <footer class="px-4 py-12 bg-secondary space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-y-6">
        <div>
          <div class="flex gap-3 mb-4">
            <span
              ><i class="fa-solid fa-graduation-cap text-lg text-white"></i
            ></span>
            <h1 class="font-bold text-white flex items-center lg:text-2xl">
              British United College
            </h1>
          </div>
          <p class="text-sm text-slate-300">
            Empowering minds and building futures since 1965.
          </p>
        </div>

        <div>
          <h1 class="font-bold text-white mb-4">Quick Links</h1>
          <ul class="*:text-slate-300 *:hover:text-white space-y-2">
            <li><a href="#">About Us</a></li>
            <li><a href="#">Admissions</a></li>
            <li><a href="#">Academin Programs</a></li>
            <li><a href="#">Student Life</a></li>
          </ul>
        </div>

        <div>
          <h1 class="font-bold text-white mb-4">Student Resources</h1>
          <ul class="*:text-slate-300 *:hover:text-white space-y-2">
            <li><a href="#">Library</a></li>
            <li><a href="#">Student Portal</a></li>
            <li><a href="#">Career Services</a></li>
            <li><a href="#">Clubs & Activities</a></li>
          </ul>
        </div>

        <div>
          <h1 class="font-bold text-white mb-4">Connect</h1>
          <ul class="*:text-slate-300 space-y-2">
            <li><a href="#">123 University Avenue</a></li>
            <li><a href="#">London, UK SW1A 1AA</a></li>
            <li><a href="#">+44 20 7123 4567</a></li>
            <li><a href="#">info@british.edu</a></li>
          </ul>
        </div>
      </div>
      <hr class="text-slate-600" />
      <p class="text-slate-300 text-center">
        &copy; 2025 British United College. All rights reserved.
      </p>
    </footer>
  </body>
</html>
