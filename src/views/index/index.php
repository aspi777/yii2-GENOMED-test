<?php
/**
 * @var yii\web\View $this
 */
?>
<div class="create-link">
    <div class="row">
        <div class="col-12">
            <form name="create-form">
                <div class="col-6 mb-2">
                    <label class="form-label">
                        Введите ссылку для которой необходимо сделать короткую версию
                    </label>
                    <input name="link" type="text" class="form-control" placeholder="Ссылка">
                    <div class="invalid-feedback">
                    </div>
                </div>
                <div>
                    <button type="submit" class="btn btn-success">
                        OK
                    </button>
                </div>
            </form>
            <div class="result">
                <div class="col-6 link-content">
                </div>
                <div class="col-6 qr-content">
                </div>
            </div>
        </div>
    </div>
</div>

