<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Facebook-style Index Design</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{
      --fb-blue: #1877F2;
      --muted: #65676b;
      --card-bg: #ffffff;
      --page-bg: #f0f2f5;
    }
    body{
      background: var(--page-bg);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      padding-top: 64px; /* space for fixed navbar */
    }
    /* Top navbar */
    .topbar{
      background: #fff;
      border-bottom: 1px solid #e6e6e6;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1030;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .brand-logo{
      color: var(--fb-blue);
      font-weight: 700;
      font-size: 20px;
      letter-spacing: -0.5px;
    }
    .search-input{
      min-width: 320px;
      max-width: 520px;
      background: #f0f2f5;
      border: none;
      border-radius: 999px;
      padding-left: 14px;
      padding-right: 14px;
      height: 40px;
    }
    .left-sidebar, .right-sidebar{
      position: sticky;
      top: 80px;
    }
    .profile-pic{
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
    }
    .stories{
      display: flex;
      gap: 12px;
      overflow-x: auto;
      padding: 12px 0;
    }
    .story{
      min-width: 110px;
      height: 180px;
      border-radius: 12px;
      background-size: cover;
      background-position: center;
      position: relative;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      flex: 0 0 auto;
    }
    .story .owner{
      position: absolute;
      bottom: 10px;
      left: 10px;
      color: white;
      font-weight: 600;
      text-shadow: 0 1px 3px rgba(0,0,0,0.6);
    }
    .create-post{
      background: #fff;
      border-radius: 10px;
      padding: 12px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .post-card{
      background: #fff;
      border-radius: 10px;
      padding: 0;
      box-shadow: 0 1px 6px rgba(0,0,0,0.06);
      overflow: hidden;
    }
    .post-actions button{
      border: none;
      background: transparent;
      width: 100%;
    }
    .right-widget{
      background: #fff;
      border-radius: 10px;
      padding: 12px;
      box-shadow: 0 1px 6px rgba(0,0,0,0.04);
    }
    .scroll-hide::-webkit-scrollbar{display:none}
    @media (max-width: 991px){
      .search-input{min-width:200px}
    }
    @media (max-width: 767px){
      body{padding-top:56px}
      .topbar{height:56px}
    }
  </style>
</head>
<body>

  <!-- Top navigation -->


  <div class="topbar shadow-sm">
    <div class="container-fluid">
        <div class="row">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2 me-3">
                    <div class="brand-logo ms-1">FaceMock</div>
                </div>


                <div class="ms-auto">
                    <a href="{{ route("users.create") }}" class="btn btn-primary"> Create New Account</a>
                </div>
                <div class="ms-auto">
                  <a href="{{ route("profiles.create") }}" class="btn btn-primary"> + Add Profile Data</a>
                </div>
                <div class="ms-auto">
                  <a href="{{ route("categories.create") }}" class="btn btn-primary"> + Add Category</a>
                </div>
                <div class="ms-auto">
                  <a href="{{ route("posts.create") }}" class="btn btn-primary"> Create Post</a>
                </div>
                 <div class="ms-auto">
                  <a href="{{ route("comments.create") }}" class="btn btn-primary"> Comment on Post</a>
                </div>

                 <div class="ms-auto">
                  <a href="{{ route("tags.create") }}" class="btn btn-primary"> Tag Create</a>
                </div>

                <div class=" d-flex align-items-center gap-2">
                    <button class="btn btn-light rounded-circle" title="Home"><i class="bi bi-house-door-fill"></i></button>
                    <button class="btn btn-light rounded-circle" title="Messenger"><i class="bi bi-chat-dots-fill"></i></button>
                    <button class="btn btn-light rounded-circle" title="Notifications"><i class="bi bi-bell-fill"></i></button>

                    <div class="d-flex align-items-center ms-2">
                    <img src="https://i.pravatar.cc/40?img=5" alt="me" class="profile-pic me-2">
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>

  <!-- Main content -->
  <div class="container mt-3">
    <div class="row gy-3">

      <!-- Left sidebar -->
      <aside class="col-lg-3 d-none d-lg-block">
        <div class="left-sidebar">
          <div class="card p-3 mb-3">
            <div class="d-flex align-items-center gap-3">
              <img src="https://i.pravatar.cc/60?img=5" class="profile-pic" alt="you">
              <div>
                <div style="font-weight:700">Utpol Odekary</div>
                <small class="text-muted">Thakurgaon, BD</small>
              </div>
            </div>
          </div>

          <div class="card p-3 mb-3">
            <h6>Shortcuts</h6>
            <ul class="list-unstyled mb-0">
              <li class="py-2"><i class="bi bi-people me-2"></i> Friends</li>
              <li class="py-2"><i class="bi bi-flag me-2"></i> Pages</li>
              <li class="py-2"><i class="bi bi-calendar-event me-2"></i> Events</li>
              <li class="py-2"><i class="bi bi-clock-history me-2"></i> Memories</li>
            </ul>
          </div>

          <div class="card p-3 mb-3">
            <h6>Explore</h6>
            <ul class="list-unstyled mb-0">
              <li class="py-2"><i class="bi bi-camera-video me-2"></i> Reels</li>
              <li class="py-2"><i class="bi bi-shop me-2"></i> Marketplace</li>
              <li class="py-2"><i class="bi bi-people-fill me-2"></i> Groups</li>
            </ul>
          </div>
        </div>
      </aside>

      <!-- Center feed -->
      <main class="col-lg-6">

        <!-- Stories -->
        <div class="create-post mb-3">
          <div class="stories scroll-hide">
            <div class="story" style="background-image:url('https://picsum.photos/seed/s1/400/700')">
              <div class="owner">Create story</div>
            </div>
            <div class="story" style="background-image:url('https://picsum.photos/seed/s2/400/700')">
              <div class="owner">Aisha</div>
            </div>
            <div class="story" style="background-image:url('https://picsum.photos/seed/s3/400/700')">
              <div class="owner">Rafi</div>
            </div>
            <div class="story" style="background-image:url('https://picsum.photos/seed/s4/400/700')">
              <div class="owner">Nabila</div>
            </div>
            <div class="story" style="background-image:url('https://picsum.photos/seed/s5/400/700')">
              <div class="owner">Hossain</div>
            </div>
          </div>
        </div>

        <!-- Create post box -->
        <div class="create-post mb-3">
          <div class="d-flex gap-3">
            <img src="https://i.pravatar.cc/46?img=5" class="profile-pic" alt="me">
            <div class="w-100">
              <input class="form-control mb-2" placeholder="What's on your mind, Utpol?" />
              <div class="d-flex gap-2">
                <button class="btn btn-light w-100"><i class="bi bi-pencil-square me-2"></i>Create post</button>
                <button class="btn btn-light w-100"><i class="bi bi-camera-fill me-2"></i>Photo</button>
                <button class="btn btn-light w-100"><i class="bi bi-emoji-smile-fill me-2"></i>Feeling</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Post card example -->
        <div class="post-card mb-3">
          <div class="p-3 d-flex align-items-start gap-3">
            <img src="https://i.pravatar.cc/56?img=12" class="profile-pic" alt="author">
            <div class="w-100">
              <div class="d-flex justify-content-between">
                <div>
                  <div style="font-weight:700">Aisha Rahman</div>
                  <small class="text-muted">2 hr · <i class="bi bi-globe2"></i></small>
                </div>
                <div>
                  <button class="btn btn-sm btn-light"><i class="bi bi-three-dots"></i></button>
                </div>
              </div>
              <p class="mt-2 mb-2">Lovely day to explore the countryside — captured some amazing views!</p>
            </div>
          </div>
          <img src="https://picsum.photos/seed/post1/900/450" alt="post img" class="w-100" style="height:auto;display:block;">
          <div class="p-2">
            <div class="d-flex justify-content-between small text-muted px-2">
              <div>👍 1.2K</div>
              <div>256 comments · 34 shares</div>
            </div>
            <hr class="my-2">
            <div class="d-flex post-actions">
              <div class="col-4 text-center"><button><i class="bi bi-hand-thumbs-up"></i> Like</button></div>
              <div class="col-4 text-center"><button><i class="bi bi-chat-left-text"></i> Comment</button></div>
              <div class="col-4 text-center"><button><i class="bi bi-share"></i> Share</button></div>
            </div>
          </div>
        </div>

        <!-- Another post (text-only) -->
        <div class="post-card mb-3 p-3">
          <div class="d-flex gap-3 align-items-start">
            <img src="https://i.pravatar.cc/56?img=8" class="profile-pic" alt="author">
            <div>
              <div style="font-weight:700">Rafi Ahmed</div>
              <small class="text-muted">Yesterday</small>
              <p class="mt-2">Working on a new web project — excited to share the tutorial soon. Stay tuned!</p>
            </div>
          </div>
          <div class="p-2">
            <div class="d-flex justify-content-between small text-muted px-2">
              <div>👍 420</div>
              <div>48 comments</div>
            </div>
            <hr class="my-2">
            <div class="d-flex post-actions">
              <div class="col-4 text-center"><button><i class="bi bi-hand-thumbs-up"></i> Like</button></div>
              <div class="col-4 text-center"><button><i class="bi bi-chat-left-text"></i> Comment</button></div>
              <div class="col-4 text-center"><button><i class="bi bi-share"></i> Share</button></div>
            </div>
          </div>
        </div>

        <!-- Pagination / load more -->
        <div class="text-center mb-5">
          <button class="btn btn-outline-secondary">See more posts</button>
        </div>

      </main>

      <!-- Right sidebar -->
      <aside class="col-lg-3 d-none d-lg-block">
        <div class="right-sidebar">

          <div class="right-widget mb-3">
            <h6>Contacts</h6>
            <ul class="list-unstyled mb-0">
              <li class="d-flex align-items-center gap-2 py-2"><img class="profile-pic" src="https://i.pravatar.cc/40?img=10"> <span>Rina</span></li>
              <li class="d-flex align-items-center gap-2 py-2"><img class="profile-pic" src="https://i.pravatar.cc/40?img=11"> <span>Monir</span></li>
              <li class="d-flex align-items-center gap-2 py-2"><img class="profile-pic" src="https://i.pravatar.cc/40?img=12"> <span>Shamim</span></li>
            </ul>
          </div>

          <div class="right-widget mb-3">
            <h6>Sponsored</h6>
            <div class="mb-2">
              <img src="https://picsum.photos/seed/ad1/300/150" class="img-fluid rounded mb-2" />
              <div class="small text-muted">Try our new shop — 50% off today.</div>
            </div>
          </div>

          <div class="right-widget">
            <h6>Birthdays</h6>
            <div class="small text-muted">No birthdays today</div>
          </div>

        </div>
      </aside>

    </div>
  </div>

  <!-- Footer / small screen nav -->
  <nav class="navbar fixed-bottom d-md-none navbar-light bg-white border-top">
    <div class="container justify-content-around">
      <a class="nav-link text-center" href="#"><i class="bi bi-house-door-fill"></i><div style="font-size:10px">Home</div></a>
      <a class="nav-link text-center" href="#"><i class="bi bi-people"></i><div style="font-size:10px">Friends</div></a>
      <a class="nav-link text-center" href="#"><i class="bi bi-plus-circle-fill"></i><div style="font-size:10px">Create</div></a>
      <a class="nav-link text-center" href="#"><i class="bi bi-bell"></i><div style="font-size:10px">Notifications</div></a>
      <a class="nav-link text-center" href="#"><i class="bi bi-list"></i><div style="font-size:10px">Menu</div></a>
    </div>
  </nav>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
