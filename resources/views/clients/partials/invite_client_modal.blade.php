<div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientModalLabel" aria-hidden="true" data-bs-backdrop="static"
     data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="invite_client_form">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="addClientModalLabel">@lang('cruds.global.invite') @lang('cruds.client.title_singular')</h5>
                    <button type="button" class="btn-close close-modal"></button>
                </div>

                <div class="modal-body">

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">@lang('cruds.client.fields.name')</label>
                        <input type="text" name="name" class="form-control" required />
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">@lang('cruds.client.fields.email')</label>
                        <input type="email" name="email" class="form-control" required />
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm close-modal">@lang('cruds.global.cancel')</button>
                    <button type="submit" class="btn btn-primary btn-sm">@lang('cruds.global.save')</button>
                </div>

            </form>

        </div>
    </div>
</div>
