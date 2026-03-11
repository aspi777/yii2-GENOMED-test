$(document).ready(function() {
    const init = function () {
        submitForm.setSubmitEvent()
    }

    const submitForm = {
        formElement: $('[name="create-form"]'),
        requestUrl: '/links',
        input: $('[name="link"]'),
        button: $('button[type="submit"]'),
        setSubmitEvent: function () {
            this.formElement.submit(event => {
                event.preventDefault()

                this.disableButton(true)
                this.hideError()
                this.submitForm()
            })
        },
        submitForm: function () {
            const data = this.formElement.serialize()

            $.post(this.requestUrl, data)
                .done(response => {
                    this.formElement.hide()
                    showResult.init(response.id)
                })
                .fail(response => {
                    errorMessage = response.responseJSON?.errors?.link
                    this.showError(errorMessage)
                    this.disableButton(false)
                })
        },
        showError: function (errorMessage) {
            this.input.addClass('is-invalid')
            this.formElement.find('.invalid-feedback').text(errorMessage)
        },
        hideError: function () {
            this.input.removeClass('is-invalid')
        },
        disableButton: function (isDisabled) {
            this.button.attr('disabled', isDisabled)
        },
    }

    const showResult = {
        init: function (id) {
            this.getData(id)
        },
        linkContentBlock: $('.link-content'),
        qrCodeContentBlock: $('.qr-content'),
        getData: function (id) {
            $.get('/links/' + id)
                .done(response => {
                    this.insertLink(response.shortLink)
                    this.insertQR(response.qrImageData)
                })
        },
        insertLink: function (link) {
            const linkElement = $('<a>')
            linkElement.attr('href', link)
            linkElement.attr('target', '_blank')
            linkElement.text(link)

            this.linkContentBlock.empty()
            this.linkContentBlock.append(linkElement)
        },
        insertQR: function (imageData) {
            const image = $('<img>')
            image.addClass('img')
            image.attr('src', imageData)

            this.qrCodeContentBlock.empty()
            this.qrCodeContentBlock.append(image)
        }
    }

    init()
})
