<div class="modal modal-blur fade" id="delete-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-status bg-danger"></div>
            <form method="POST" action="#">
                @csrf
                @method('DELETE')
                <div class="modal-body text-center py-4">
                    <i class="ti ti-alert-triangle fs-1 text-danger d-block mb-2"></i>
                    <h3>Una uhakika?</h3>
                    <div class="text-secondary">Unataka kufuta <strong data-name></strong>?</div>
                </div>
                <div class="modal-footer">
                    <div class="w-100"><div class="row">
                        <div class="col"><button type="button" class="btn w-100" data-bs-dismiss="modal">Ghairi</button></div>
                        <div class="col"><button class="btn btn-danger w-100">Futa</button></div>
                    </div></div>
                </div>
            </form>
        </div>
    </div>
</div>