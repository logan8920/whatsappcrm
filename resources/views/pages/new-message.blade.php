@extends('layouts.main')
@section('title')
    {{$heading ?? 'New Message'}}
@endsection


@section('content')

    <div class="content pb-0">

        <!-- Page Header -->
        <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
            <div>
                <h4 class="mb-0">{{ $heading ?? 'Heading' }}</h4>
            </div>
        </div>
        <!-- End Page Header -->

        <!-- start row -->
        <div class="py-1">
            <div class="card p-4">
                <h4 class="mb-3">Send Template Message</h4>
                <p class="text-muted mb-4">Send a WhatsApp template message to a contact. Only approved templates can be
                    used for initial contact.</p>

                <form method="POST" action="" autocomplete="off">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="number">Phone Number *</label>
                            <input type="text" class="form-control" name="number" id="number" required placeholder="+918459418960">
                            <small class="text-muted">Include country code (e.g., +1 for US)</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="messageType">Select Message Type</label>
                            <select class="form-select" name="messageType" id="messageType" required>
                                <option selected value="">Choose a contact...</option>
                                <option value="file-u">File</option>
                                <option value="text-u">Text</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" style="display:none" id="messageBox">
                        <div class="col-md-12" id="text-u" style="display:none">
                            <label for="messageText" class="form-label fw-semibold">Enter Message</label>
                            <textarea name="message" class="form-control" id="messageText" placeholder="Enter Message Text..."></textarea>
                        </div>
                        <div class="col-md-12" id="file-u" style="display:none">
                            <label for="formFile" class="form-label fw-semibold">Choose file</label>
                            <input class="form-control" type="file" id="formFile" name="file">
                        </div>
                    </div>

                    <div class="alert alert-primary">
                        <strong>WhatsApp Business Rules</strong><br>
                        Only approved template messages can be sent to users who haven't messaged your business first.
                        Once a user replies, you can send free-form messages for 24 hours.
                    </div>

                    <button type="submit" class="btn btn-primary px-4">Send Message</button>
                </form>
            </div>
        </div>
        <!-- end row -->
    </div>

@endsection

@section('js')

    <script>
        $(document).ready(function () {

            $(messageType).change(function () {
                const type = this.value;
                const $messageBox = $('#messageBox');

                $messageBox.find('input,textarea').each(function () {
                    $(this).removeAttr('required');
                    $(this).attr('disabled', true);
                    $(this).parent('div').hide();
                });

                $messageBox.hide();

                if (type) {
                    const $box = $(`#${type}`);
                    $box.find('input,textarea').removeAttr('disabled');
                    $box.find('input,textarea').attr('required', true);
                    $box.show();
                    $messageBox.show();
                }

            });


            $(messageType).trigger('change');
        })
    </script>

@endsection