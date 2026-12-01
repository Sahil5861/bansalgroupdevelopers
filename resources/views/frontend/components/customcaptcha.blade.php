<div class="col-12">
    <label for="captcha" class="form-label">
        Security verification <strong>*</strong>
    </label>

    <div class="d-flex align-items-center gap-3 flex-wrap mb-2">
        <div class="captcha-question p-3 rounded border bg-light">
            <strong id="captchaQuestion">
                {{ $num1 }} + {{ $num2 }} = ?
            </strong>
        </div>

        <button type="button"
                class="btn btn-outline-secondary btn-sm"
                id="refreshCaptcha"
                title="Refresh CAPTCHA">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
    </div>

    <input
        type="number"
        name="captcha"
        id="captcha"
        class="form-control"
        placeholder="Enter the sum"
        autocomplete="off"
        required
    >

    <div class="invalid-feedback" id="captchaFeedback">
        Please enter the correct answer.
    </div>
</div>