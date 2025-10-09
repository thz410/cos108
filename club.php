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
    <title>BUC-Club Register</title>
  </head>
  <body>
    <!-- Header Start  -->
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
          class="hidden md:flex flex-1 justify-end items-center gap-2 pr-2 font-medium text-slate-600 lg:gap-4 lg:text-xl *:hover:text-blue-700 *:cursor-pointer"
        >
          <a href="index.php">Home</a>
          <a href="#">About</a>
          <a href="#">Clubs & Activities</a>
          <a href="#">Contact</a>
          <a href="#">Admin</a>
        </div>
      </nav>
      <!-- Navigation End  -->
    </header>
    <!-- Header End  -->

    <!-- Main Start  -->
    <main>
      <!-- Section-1 Start  -->
      <section class="px-6 py-20 bg-gradient-to-b from-white to-slate-50">
        <div class="text-center">
          <h1 class="font-bold text-4xl mb-8 md:text-6xl">
            Student Clubs & Activities
          </h1>
          <p class="mb-8 md:text-xl">
            Discover your passion, make lifelong friends, and enhance your
            university experience through our diverse range of student
            organizations.
          </p>
          <div
            class="bg-white border border-slate-300 px-3 py-3 mb-8 rounded-xl text-start space-x-3 has-focus-visible:ring-2 has-focus-visible:ring-slate-300 has-focus-visible:ring-offset-2 has-focus-visible:border-black max-w-md mx-auto"
          >
            <span
              ><i class="fa-solid fa-magnifying-glass text-slate-300"></i
            ></span>
            <input
              type="text"
              name="search"
              placeholder="Search clubs..."
              class="placeholder:text-slate-500 placeholder:text-lg focus-visible:outline-0"
            />
          </div>
          <div
            class="space-y-3 text-sm font-medium flex flex-col md:text-base md:flex-row md:space-x-3 md:space-y-0 md:justify-center"
          >
            <button class="py-3 px-8 bg-primary rounded-md text-white">
              Register for a Club
            </button>
            <button
              class="border py-3 px-8 rounded-md text-emerald-600 hover:text-secondary hover:bg-emerald-50"
            >
              Start a New Club
            </button>
          </div>
        </div>
      </section>
      <!-- Section-1 End  -->

      <!-- Section-2 Start -->
      <section class="px-6 pb-10 bg-slate-50">
        <div
          class="bg-gradient-to-b from-white to-slate-50 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3 *:hover:shadow-lg transition-shadow mb-8"
        >
          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span
                ><i class="fa-solid fa-music text-3xl text-purple-600"></i
              ></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                52 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">Music Society</h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Arts & Culture
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              Express yourself through various musical genres and performances.
              We organize concerts, open mic nights, and music workshops.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Wednesdays 6:00 PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Music Hall
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span
                ><i class="fa-solid fa-bolt text-3xl text-emerald-600"></i
              ></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                38 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">Tennis Club</h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Sports
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              Improve your game and compete in inter-university tournaments. All
              skill levels welcome from beginners to advanced players.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Tuesdays & Thursdays
              4:00 PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Tennis Courts
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span
                ><i class="fa-solid fa-trophy text-3xl text-amber-600"></i
              ></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                85 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">Football Club</h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Sports
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              Join our championship-winning team and showcase your skills.
              Training sessions and competitive matches throughout the year.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Mondays & Fridays 5:00
              PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Sports Field
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span><i class="fa-solid fa-book-open text-3xl"></i></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                28 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">Debate Society</h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Academic
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              Sharpen your public speaking and critical thinking skills.
              Participate in local and national debate competitions.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Thursdays 7:00 PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Lecture Hall B
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span><i class="fa-solid fa-camera text-3xl"></i></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                45 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">Photography Club</h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Arts & Culture
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              Capture moments and develop your photogaphy skills. Regular photo
              walks, workshops, and exhibitions.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Saturdays 2:00 PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Art Studio
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span
                ><i class="fa-solid fa-palette text-rose-500 text-3xl"></i
              ></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                33 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">Art Society</h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Arts & Culture
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              Explore various art froms including painting, sculpture, and
              digital art. Showcase your work in our annual exhibition.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Wednesdays 3:00 PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Art Studio
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span
                ><i class="fa-solid fa-code text-blue-500 text-3xl"></i
              ></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                67 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">
              Computer Science Society
            </h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Academic
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              Connect with fellow tech enthusiasts. Coding workshops,
              hackathons, and industry networking events.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Fridays 3:00 PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Computer Lab
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span
                ><i class="fa-solid fa-globe text-emerald-600 text-3xl"></i
              ></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                92 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">
              International Students Society
            </h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Community
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              A welcoming community for international students. Cultural events,
              support networks, and friendship building.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Sundays 4:00 PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Student Center
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>

          <div class="border border-slate-200 p-6 rounded-md">
            <div class="w-full flex items-center justify-between">
              <span
                ><i class="fa-solid fa-heart text-amber-700 text-3xl"></i
              ></span>
              <p
                class="text-xs font-bold px-2.5 py-0.5 bg-slate-200 rounded-4xl"
              >
                41 Members
              </p>
            </div>
            <h1 class="text-xl font-semibold mt-1.5">Volunteer Society</h1>
            <span
              class="mt-1.5 p-2.5 text-secondary font-semibold text-xs px-2.5 py-0.5 border border-slate-300 rounded-4xl"
            >
              Community
            </span>
            <p class="mt-6 text-slate-600 text-sm">
              Make a difference in the community through various volunteer
              opportunities and charity events.
            </p>
            <p class="text-slate-600 text-sm mt-4">
              <span class="font-semibold">Meets: </span>Saturdays 4:00 PM
            </p>
            <p class="text-slate-600 text-sm mt-2">
              <span class="font-semibold">Location: </span>Community Center
            </p>
            <button
              class="mt-3 py-2 px-4 bg-primary w-full rounded-md text-white"
            >
              Join This Club
            </button>
          </div>
        </div>
      </section>
      <!-- Section-2 End  -->

      <!-- Section-3 Start  -->
      <section class="bg-primary">
        <div class="text-center px-4 py-16">
          <h1 class="text-3xl mb-4 text-white">Ready to Get Involved?</h1>
          <p class="text-xl mb-8 text-white">
            Join a club today and make the most of your university experience.
            Connect with peers who share yur interests and develop new skills.
          </p>
          <button class="mt-3 py-2 px-4 bg-white rounded-md text-primary">
            Register Now
          </button>
        </div>
      </section>
      <!-- Section-3 End  -->
    </main>
    <!-- Main End  -->

    <footer class="px-4 py-12 bg-secondary">
      <div class="flex gap-3 mb-4 justify-center items-center">
        <span
          ><i class="fa-solid fa-graduation-cap text-lg text-white"></i
        ></span>
        <h1 class="font-bold text-white flex lg:text-2xl">
          British United College
        </h1>
      </div>
      <p class="text-sm text-center text-slate-300 mb-4">
        Empowering minds and building futures since 1965.
      </p>
      <p class="text-xs text-slate-300 text-center">
        &copy; 2025 British United College. All rights reserved.
      </p>
    </footer>
  </body>
</html>
