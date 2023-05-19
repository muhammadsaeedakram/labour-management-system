<header class="header-part">
   <div class="container-navbar">
      <div class="header-content">
         <div class="header-left">
            <a href="{{url('/')}}" class="header-logo">
                <img src="{{url('/public/frontend/images/logo.png')}}" alt="logo">
            </a>
         </div>
         <div class="header-right">
            <ul class="header-list">
               <li class="header-item">
                    <a href="{{url('/')}}" class="mobile-widget"><i class="fas fa-home"></i><span>Home</span></a>
                </li>
                <li class="header-item">
                    <a href="bookmark.html" class="mobile-widget"><i class="fas fa-bell"></i><span>Notifications</span></a>
                </li>
                <li class="header-item">
                    <a href="bookmark.html" class="mobile-widget"><i class="fas fa-heart"></i><span>Favorites</span></a>
                </li>
                <li class="header-item">
                    <a href="bookmark.html" class="mobile-widget"><i class="fas fa-envelope"></i><span>Messages</span></a>
                </li>
                @if (Auth::check())
                    @if(Auth::user()->user_type == 'admin')
                        <li class="header-item">
                            <a href="{{ url('admin/dashboard') }}" class="mobile-widget"><span>Admin Dashboard</span></a>
                        </li>
                    @else
                        <li class="header-item">
                            <a href="" class="mobile-widget"><i class="fas fa-user"></i><span>{{Auth::user()->name}}</span></a>
                        </li>
                    @endif
                @else
                    <li class="header-item">
                        <a href="{{route('login')}}" class="mobile-widget"><i class="fas fa-user"></i><span>Join Me</span></a>
                    </li>
                @endif
                
            </ul>
            <a href="ad-post.html" class="btn btn-inline post-btn"><i
               class="fas fa-plus-circle"></i><span>post your ad</span></a>
         </div>
      </div>
   </div>
</header>