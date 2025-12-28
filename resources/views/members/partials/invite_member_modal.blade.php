<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true" data-bs-backdrop="static"
     data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="invite_member_form">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="addMemberModalLabel">@lang('cruds.global.invite') @lang('cruds.member.title_singular')</h5>
                    <button type="button" class="btn-close close-modal"></button>
                </div>

                <div class="modal-body">

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">@lang('cruds.member.fields.name')</label>
                        <input type="text" name="name" class="form-control" required />
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">@lang('cruds.member.fields.email')</label>
                        <input type="email" name="email" class="form-control" required />
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label class="form-label">@lang('cruds.member.fields.role')</label>
                        <select name="role" id="role" class="form-control" required>
                            @foreach (config('app.roles') as $key => $value)
                                <option value="{{$key}}">{{$value}}</option>
                            @endforeach
                        </select>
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
