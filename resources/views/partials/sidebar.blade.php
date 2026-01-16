<style>
/* Force royal blue sidebar - inline for maximum priority */
#layout-menu .menu-item.active,
#layout-menu .menu-item.active > .menu-link {
    background-color: #4169E1 !important;
}
#layout-menu .menu-item.active .menu-link,
#layout-menu .menu-item.active .menu-icon,
#layout-menu .menu-item.active span,
#layout-menu .menu-item.active div {
    color: #FFFFFF !important;
}
#layout-menu .menu-link,
#layout-menu .menu-icon {
    color: #4169E1 !important;
}
#layout-menu .menu-link:hover {
    background-color: rgba(65, 105, 225, 0.1) !important;
}
</style>
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme" style="--menu-link-color: #4169E1; --menu-icon-color: #4169E1;">
  <div class="app-brand demo">
    <a href="{{ route('dashboard.index') }}" class="app-brand-link">
      <img src="{{ asset('assets/bgpicture/logo.jpg') }}" alt="SBLMS Logo" class="app-brand-logo demo" width="32" height="22">
      <span class="app-brand-text demo menu-text fw-bold">SBLMS</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
      <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">

    {{-- Dashboard (Visible for all roles) --}}
    <li class="menu-item {{ request()->routeIs('dashboard.index') ? 'active open' : '' }}">
      <a href="{{ route('dashboard.index') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-layout-dashboard"></i>
        <div data-i18n="Dashboard">Dashboard</div>
      </a>
    </li>

    {{-- User Management (Visible ONLY for Super Admin) --}}
    @role('super-admin')
      <li class="menu-item {{ request()->is('user-management*') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons ti ti-user"></i>
          <div data-i18n="User Management">User Management</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ request()->routeIs('user-management.index') ? 'active' : '' }}">
            <a href="{{ route('user-management.index') }}" class="menu-link">
              <div data-i18n="List">List</div>
            </a>
          </li>

          <li class="menu-item {{ request()->routeIs('user-management.pending-approval') ? 'active' : '' }}">
            <a href="{{ route('user-management.pending-approval') }}" class="menu-link">
              <div data-i18n="List of Approval">List of Approval</div>
            </a>
          </li>

          <li class="menu-item {{ request()->routeIs('user-management.faculty-creation.index') ? 'active' : '' }}">
            <a href="{{ route('user-management.faculty-creation.index') }}" class="menu-link">
              <div data-i18n="Faculty">Faculty</div>
            </a>
          </li>
        </ul>
      </li>

      {{-- Books Management --}}
      <li class="menu-item {{ request()->is('books-management*') || request()->is('borrow-books*') || request()->is('book-assignment*') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons ti ti-book"></i>
          <div data-i18n="Books Management">Books Management</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ request()->routeIs('books-management.index') ? 'active' : '' }}">
            <a href="{{ route('books-management.index') }}" class="menu-link">
              <div data-i18n="Collection">Collection</div>
            </a>
          </li>
          <li class="menu-item {{ request()->routeIs('book-assignment.index') ? 'active' : '' }}">
            <a href="{{ route('book-assignment.index') }}" class="menu-link">
              <div data-i18n="Assign Book">Assign Book</div>
            </a>
          </li>
          <li class="menu-item {{ request()->routeIs('borrow-books.index') ? 'active' : '' }}">
            <a href="{{ route('borrow-books.index') }}" class="menu-link">
              <div data-i18n="Pending Borrows">Pending Borrows</div>
            </a>
          </li>
          <li class="menu-item {{ request()->routeIs('borrow-books.approved') ? 'active' : '' }}">
            <a href="{{ route('borrow-books.approved') }}" class="menu-link">
              <div data-i18n="Approved Request">Approved Request</div>
            </a>
          </li>
          <li class="menu-item {{ request()->routeIs('book-recommendations.index') ? 'active' : '' }}">
            <a href="{{ route('book-recommendations.index') }}" class="menu-link">
              <div data-i18n="Recommendations">Recommendations</div>
            </a>
          </li>
        </ul>
      </li>

      {{-- Digital Resources --}}

      {{-- E Journal Management --}}
      <li class="menu-item {{ request()->is('ejournals*') && !request()->routeIs('ejournals.index') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons ti ti-notebook"></i>
          <div data-i18n="E-Journal Mgt.">E-Journal Mgt.</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ request()->routeIs('ejournals.list') ? 'active' : '' }}">
            <a href="{{ route('ejournals.list') }}" class="menu-link">
              <div data-i18n="List">List</div>
            </a>
          </li>
          <li class="menu-item {{ request()->routeIs('ejournals.add') ? 'active' : '' }}">
            <a href="{{ route('ejournals.add') }}" class="menu-link">
              <div data-i18n="Add">Add</div>
            </a>
          </li>
        </ul>
      </li>

      {{-- E-Book Management --}}
      <li class="menu-item {{ request()->is('ebooks*') && !request()->routeIs('ebooks.index') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons ti ti-book-2"></i>
          <div data-i18n="E-Book Mgt.">E-Book Mgt.</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ request()->routeIs('ebooks.list') ? 'active' : '' }}">
            <a href="{{ route('ebooks.list') }}" class="menu-link">
              <div data-i18n="List">List</div>
            </a>
          </li>
          <li class="menu-item {{ request()->routeIs('ebooks.add') ? 'active' : '' }}">
            <a href="{{ route('ebooks.add') }}" class="menu-link">
              <div data-i18n="Add">Add</div>
            </a>
          </li>
        </ul>
      </li>

      {{-- News & Magazine Management --}}
      <li class="menu-item {{ request()->is('news&magazine*') && !request()->routeIs('news&magazine.index') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons ti ti-news"></i>
          <div data-i18n="News & Magazine Mgt.">News & Magazine Mgt.</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ request()->routeIs('news&magazine.list') ? 'active' : '' }}">
            <a href="{{ route('news&magazine.list') }}" class="menu-link">
              <div data-i18n="List">List</div>
            </a>
          </li>
          <li class="menu-item {{ request()->routeIs('news&magazine.add') ? 'active' : '' }}">
            <a href="{{ route('news&magazine.add') }}" class="menu-link">
              <div data-i18n="Add">Add</div>
            </a>
          </li>
        </ul>
      </li>

      {{-- OER Management --}}
      <li class="menu-item {{ request()->is('OER*') && !request()->routeIs('oer.index') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons ti ti-school"></i>
          <div data-i18n="OER Mgt.">OER Mgt.</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ request()->routeIs('oer.list') ? 'active' : '' }}">
            <a href="{{ route('oer.list') }}" class="menu-link">
              <div data-i18n="List">List</div>
            </a>
          </li>
          <li class="menu-item {{ request()->routeIs('oer.add') ? 'active' : '' }}">
            <a href="{{ route('oer.add') }}" class="menu-link">
              <div data-i18n="Add">Add</div>
            </a>
          </li>
        </ul>
      </li>
    @endrole

    {{-- Ejournals --}}
    <li class="menu-item {{ request()->routeIs('ejournals.index') ? 'active open' : '' }}">
      <a href="{{ route('ejournals.index') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-notebook"></i>
        <div data-i18n="E-Journals">E-Journals</div>
      </a>
    </li>

    {{-- Ebooks --}}
    <li class="menu-item {{ request()->routeIs('ebooks.index') ? 'active open' : '' }}">
      <a href="{{ route('ebooks.index') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-book"></i>
        <div data-i18n="E-Books">E-Books</div>
      </a>
    </li>

    {{-- News and magazine --}}
    <li class="menu-item {{ request()->routeIs('news&magazine.index') ? 'active open' : '' }}">
      <a href="{{ route('news&magazine.index') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-news"></i>
        <div data-i18n="News & Magazine">News & Magazine</div>
      </a>
    </li>

    {{-- OER --}}
    <li class="menu-item {{ request()->routeIs('oer.index') ? 'active open' : '' }}">
      <a href="{{ route('oer.index') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-school"></i>
        <div data-i18n="OER">OER</div>
      </a>
    </li>

    {{-- Browse books (Visible for all roles) --}}
    <li class="menu-item {{ request()->is('browsebook*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-books"></i>
        <div data-i18n="Books">Books</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('browsebook.index') ? 'active' : '' }}">
          <a href="{{ route('browsebook.index') }}" class="menu-link">
            <div data-i18n="Collection">Collection</div>
          </a>
        </li>
        @hasanyrole('student|faculty')
          <li class="menu-item {{ request()->routeIs('browsebook.myborrows') ? 'active' : '' }}">
            <a href="{{ route('browsebook.myborrows') }}" class="menu-link">
              <div data-i18n="My Borrow">My Borrow</div>
            </a>
          </li>
        @endrole
        @hasrole('faculty')
          <li class="menu-item {{ request()->routeIs('book-recommendations.index') ? 'active' : '' }}">
            <a href="{{ route('book-recommendations.index') }}" class="menu-link">
              <div data-i18n="Recommend Book">Recommend Book</div>
            </a>
          </li>
        @endrole
      </ul>
    </li>

    {{-- Room Reservations (Visible for Faculty and Admin) --}}
    @hasanyrole('faculty|super-admin')
    <li class="menu-item {{ request()->routeIs('room-reservation.index') ? 'active open' : '' }}">
      <a href="{{ route('room-reservation.index') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-calendar"></i>
        <div data-i18n="Room Reservations">Room Reservations</div>
      </a>
    </li>
    @endrole
  </ul>
</aside>
