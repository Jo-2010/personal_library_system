const spanMessageErrorSuccess = document.getElementById("messageSuccessWarningError");
const inputTitleSave = document.getElementById("titleBook");
const inputAuthorSave = document.getElementById("authorBook");
const inputYearSave = document.getElementById("yearBook");
const selectPeriodSave = document.getElementById("periodBook");
const selectStatusSave = document.getElementById("statusBook");
const dropZoneInputFile = document.getElementById("dropZoneInputFile");
let dragCounter = 0;
const iconInputCoverSave = document.getElementById("iconBook");
const spanMessageInputCoverSave = document.getElementById("messageInputFile");
const inputCoverSave = document.getElementById("coverBook");
const validFormatsCoverImages = ["image/jpeg", "image/png", "image/webp"];
const maxSizeCoverImage = 5242880;
const formSave = document.getElementById("formSaveBook");

clearMessage(spanMessageErrorSuccess);

inputTitleSave.addEventListener("input", () => {
    validateTitle(inputTitleSave);
});
inputAuthorSave.addEventListener("input", () => {
    validateAuthor(inputAuthorSave);
});
inputYearSave.addEventListener("input", () => {
    validateYear(inputYearSave);
});
selectPeriodSave.addEventListener("change", () => {
    validatePeriod(selectPeriodSave);
    validateYear(inputYearSave);
    changeColorOptionSelected(selectPeriodSave);
});
selectStatusSave.addEventListener("change", () => {
    validateStatus(selectStatusSave);
    changeColorOptionSelected(selectStatusSave);
});
dropZoneInputFile.addEventListener("dragenter", (event) => {
    event.preventDefault();

    dragCounter++;

    if(dragCounter === 1) {
        dropZoneInputFile.classList.remove("inputFileGoodState", "inputFileNormalState", "inputFileErrorState");
        dropZoneInputFile.classList.add("inputFileMidTermState");

        spanMessageInputCoverSave.textContent = "Drop the image here to add it.";
    }
});
dropZoneInputFile.addEventListener("dragover", (event) => (
    event.preventDefault()
));
dropZoneInputFile.addEventListener("dragleave", (event) => {
    event.preventDefault();

    dragCounter--;

    if(dragCounter === 0) {
        dropZoneInputFile.classList.remove("inputFileMidTermState");

        spanMessageInputCoverSave.textContent = "You can drag and drop the image here or click the arrow above to add it.";
    }
});
dropZoneInputFile.addEventListener("drop", (event) => {
    event.preventDefault();

    dragCounter = 0;

    const checkedResultCover = validateCover(event.dataTransfer.files[0]);

    if(checkedResultCover === true) {
        //Here, the complete logic to modify input container design and display the preview of the cover.
        const dataTransfer = new DataTransfer();

        dataTransfer.items.add(event.dataTransfer.files[0]);

        inputCoverSave.files = dataTransfer.files;

        dropZoneInputFile.classList.remove("inputFileNormalState", "inputFileMidTermState", "inputFileErrorState");
        dropZoneInputFile.classList.add("inputFileGoodState");

        spanMessageInputCoverSave.textContent = "Image added successfully!!!";
    } else if(checkedResultCover === "Select a valid file!" || checkedResultCover === "Select a file smaller than 5 MB!") {
        dropZoneInputFile.classList.remove("inputFileMidTermState");
        dropZoneInputFile.classList.add("inputFileErrorState");

        spanMessageInputCoverSave.textContent = checkedResultCover;
    }
});
iconInputCoverSave.addEventListener("click", () => {
   inputCoverSave.click();
});
iconInputCoverSave.addEventListener("keydown", (event) => {
    if(event.key === "Enter") {
        inputCoverSave.click();
    }
});
inputCoverSave.addEventListener("change", () => {
    const checkedResultCover = validateCover(inputCoverSave.files[0]);

    if(checkedResultCover === true) {
        //Here, the complete logic to modify input container design and display the preview of the cover.
        dropZoneInputFile.classList.remove("inputFileNormalState", "inputFileMidTermState", "inputFileErrorState");
        dropZoneInputFile.classList.add("inputFileGoodState");

        spanMessageInputCoverSave.textContent = "Image added successfully!!!";
    } else if(checkedResultCover === "Select a valid file!" || checkedResultCover === "Select a file smaller than 5 MB!") {
        dropZoneInputFile.classList.remove("inputFileNormalState", "inputFileMidTermState", "inputFileGoodState");
        dropZoneInputFile.classList.add("inputFileErrorState");

        spanMessageInputCoverSave.textContent = checkedResultCover;
    }
});
formSave.addEventListener("submit", (event) => {
    validateFormSave(event);
});
formSave.addEventListener("reset", () => {
    setTimeout(() => {
        cleanAllFormFieldsErrors('#formSaveBook input:not([type="submit"]):not([type="reset"]), #formSaveBook select');
        changeColorOptionSelected(selectPeriodSave);
        changeColorOptionSelected(selectStatusSave);
    }, 0);
});

function clearMessage(spanMessage) {
    setTimeout(() => {
        spanMessage.textContent = "";
    }, 4000);
}

function changeColorOptionSelected(selectForm) {
    if(selectForm.value === "") {
        selectForm.style.color = "#767676";
    } else {
        selectForm.style.color = "#000000";
    }
}

function validateTitle(inputToValidate) {
    if(inputToValidate.value.length === 0) {
        implementErrorFormField(inputToValidate, "Title is Required.");
        return false;
    } else if(inputToValidate.value.trim().length === 0) {
        implementErrorFormField(inputToValidate, "Title cannot contain only spaces.");
        return false;
    } else if(inputToValidate.value.trim().length > 250) {
        implementErrorFormField(inputToValidate, "Title cannot exceed 250 characters.");
        return false;
    } else if(inputToValidate.validity.patternMismatch) {
        implementErrorFormField(inputToValidate, "Title contains invalid characters.");
        return false;
    } else {
        cleanFormFieldError(inputToValidate);
        return true;
    }
}

function validateAuthor(inputToValidate) {
    if(inputToValidate.value.length === 0) {
        implementErrorFormField(inputToValidate, "Author is Required.");
        return false;
    } else if(inputToValidate.value.trim().length === 0) {
        implementErrorFormField(inputToValidate, "Author cannot contain only spaces.");
        return false;
    } else if(inputToValidate.value.trim().length < 2) {
        implementErrorFormField(inputToValidate, "Author cannot contain fewer than 2 characters.");
        return false;
    } else if(inputToValidate.value.trim().length > 100) {
        implementErrorFormField(inputToValidate, "Author cannot exceed 100 characters.");
        return false;
    } else if(inputToValidate.validity.patternMismatch) {
        implementErrorFormField(inputToValidate, "Author contains invalid characters.");
        return false;
    } else {
        cleanFormFieldError(inputToValidate);
        return true;
    }
}

function validateYear(inputToValidate) {
    if(inputToValidate.value.length === 0) {
        implementErrorFormField(inputToValidate, "Year is Required.");
        return false;
    } else if(inputToValidate.value.trim().length === 0) {
        implementErrorFormField(inputToValidate, "Year cannot contain only spaces.");
        return false;
    } else if(Number(inputToValidate.value) <= 0) {
        implementErrorFormField(inputToValidate, "Year must be a positive, non-null integer.");
        return false;
    } else if(/[^0-9.,]/.test(inputToValidate.value)) {
        implementErrorFormField(inputToValidate, "Year must be numeric.");
        return false;
    } else if(/^0[0-9]+/.test(inputToValidate.value)) {
        implementErrorFormField(inputToValidate, "Year cannot contain leading zeros.");
        return false;
    } else if(/[.,]/.test(inputToValidate.value)) {
        implementErrorFormField(inputToValidate, "Year must be an integer.");
        return false;
    } else if(selectPeriodSave.value === "B.C." && Number(inputToValidate.value) > 3300) {
        implementErrorFormField(inputToValidate, "Invalid year for the period B.C.");
        return false;
    } else if(selectPeriodSave.value === "A.C." && Number(inputToValidate.value) > new Date().getFullYear()) {
        implementErrorFormField(inputToValidate, "Invalid year for the period A.C.");
        return false;
    } else {
        cleanFormFieldError(inputToValidate);
        return true;
    }
}

function validatePeriod(selectToValidate) {
    if(selectToValidate.value.trim() !== "B.C." && selectToValidate.value.trim() !== "A.C.") {
        implementErrorFormField(selectToValidate, "Select the historical period.");
        return false;
    } else {
        cleanFormFieldError(selectToValidate);
        return true;
    }
}

function validateStatus(selectToValidate) {
    if(selectToValidate.value.trim() !== "I want to read" && selectToValidate.value.trim() !== "Reading" && selectToValidate.value.trim() !== "Read") {
        implementErrorFormField(selectToValidate, "Select the book's status.");
        return false;
    } else {
        cleanFormFieldError(selectToValidate);
        return true;
    }
}

function validateCover(fileObject) {
    if(fileObject === undefined) {
        return false;
    } else if(!(validFormatsCoverImages.includes(fileObject.type))) {
        return "Select a valid file!";
    } else if(fileObject.size > maxSizeCoverImage) {
        return "Select a file smaller than 5 MB!";
    } else {
        return true;
    }
}

function validateFormSave(event) {
    const validatedTitle = validateTitle(inputTitleSave);
    const validatedAuthor = validateAuthor(inputAuthorSave);
    const validatedYear = validateYear(inputYearSave);
    const validatedPeriod = validatePeriod(selectPeriodSave);
    const validatedStatus = validateStatus(selectStatusSave);

    if(!(validatedTitle && validatedAuthor && validatedYear && validatedPeriod && validatedStatus)) {
        event.preventDefault();
    }
}

function implementErrorFormField(formField, errorMessage) {
    formField.classList.add("errorInput");
    formField.nextElementSibling.textContent = errorMessage;
    formField.nextElementSibling.classList.add("errorMessageInput");
}

function cleanFormFieldError(formField) {
    formField.classList.remove("errorInput");
    formField.nextElementSibling.textContent = "";
    formField.nextElementSibling.classList.remove("errorMessageInput");
}

function cleanAllFormFieldsErrors(CssQuerySelector) {
    const inputsSelects = document.querySelectorAll(CssQuerySelector);
    inputsSelects.forEach((formField) => {
        cleanFormFieldError(formField);
    });
}