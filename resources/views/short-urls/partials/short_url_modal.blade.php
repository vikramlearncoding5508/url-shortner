<div class="modal fade" id="addShortUrlModal" tabindex="-1" aria-labelledby="addShortUrlModalLabel" aria-hidden="true" data-bs-backdrop="static"
     data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="short_url_form">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="addShortUrlModalLabel">@lang('cruds.global.invite') @lang('cruds.member.title_singular')</h5>
                    <button type="button" class="btn-close close-modal"></button>
                </div>

                <div class="modal-body">

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">@lang('cruds.short_url.fields.original_url')</label>
                        <input type="url" name="original_url" class="form-control" required />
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
