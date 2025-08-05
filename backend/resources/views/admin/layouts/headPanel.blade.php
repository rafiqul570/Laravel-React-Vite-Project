<!-- ########## START: HEAD PANEL ########## -->
<div class="sl-header">
    <div class="sl-header-left">
        <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a></div>
        <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a></div>
    </div><!-- sl-header-left -->
    
    <div class="sl-header-right">
        <nav class="nav">
            <div class="dropdown">
                <!-- এই বাটনটি ড্রপডাউন মেনু টগল করে -->
                <a href="" class="nav-link nav-link-profile" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="logged-name">{{ Auth::user()->name }} <i class="fa fa-angle-down"></i></span>
                    <!-- আপনি চাইলে এখানে ব্যবহারকারীর প্রোফাইল ছবিও দেখাতে পারেন -->
                    {{-- <img src="../img/img3.jpg" class="wd-32 rounded-circle" alt=""> --}}
                </a>
                
                <!-- ড্রপডাউন মেনুর আইটেমগুলো -->
                <div class="dropdown-menu dropdown-menu-header wd-200">
                    <ul class="list-unstyled user-profile-nav">
                        <li>
                            <!-- প্রোফাইল পেজের লিঙ্ক (যদি থাকে) -->
                            {{-- <a href="{{ route('profile.edit') }}"><i class="icon ion-ios-person-outline"></i> Edit Profile</a> --}}
                            <a href="#"><i class="icon ion-ios-person-outline"></i> Edit Profile</a>
                        </li>
                        <li><a href="#"><i class="icon ion-ios-gear-outline"></i> Settings</a></li>
                        
                        <li>
                        <!-- লগআউট লিঙ্ক -->
                            <a href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="icon ion-power"></i> Sign Out
                            </a>
        
                        </li>
                    </ul>
                </div><!-- dropdown-menu -->
            </div><!-- dropdown -->
        </nav>
    </div><!-- sl-header-right -->
</div><!-- sl-header -->

<!-- একটি অদৃশ্য ফর্ম যা লগআউটের জন্য ব্যবহৃত হবে -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
