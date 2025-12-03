<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="logoutModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Log Out</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body m-0">
                <form action="{{ route('logout') }}" id="logoutForm" method="POST">
                    @csrf
                    <p>Are you sure you want to log out?</p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary  btn-sm" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="logoutForm" class="btn btn-danger btn-sm">Log Out</button>
            </div>
        </div>
    </div>
</div>
