<?php
namespace Seblhaire\Formsbootstrap\Contracts;

interface FormsBootstrapServiceContract {
    public function defaultForm(string $varname): string;
    public function bsOpen(array $data) : string;
    public function bsHidden(array $data) : string;
    public function bsText(array $data) : string;
    public function bsNumber(array $data) : string;
    public function bsRange(array $data) : string;
    public function bsTextarea(array $data) : string;
    public function bsEmail(array $data = []) : string;
    public function bsPassword(array $data  = []) : string;
    public function bsPasswordWithConfirm(array $data  = []) : string;
    public function bsSelect(array $data) : string;
    public function bsCheckbox(array $data) : string;
    public function bsRadio(array $data) : string;
    public function bsSubmit(array $data) : string;
    public function bsButton(array $data) : string;
    public function bsColorpicker(array $data) : string;
    public function bsEditor(array $data) : string;
    public function bsClose() : string;
    public function validateEditorParams(?array $params = null, ?array $addTranslations = null): string;
    public function printJs(): string;
    public function printJsById(string $id): string;
    public function translateOrPrint(string $key) : string;
}
