import { Livewire } from "../../vendor/livewire/livewire/dist/livewire.esm.js";

Livewire.start();

function initializeEditorBridge(): void {
  if (document.body.dataset.editorMode !== "true") {
    return;
  }

  import("@narsil-ui/live-editor/core/preview-bridge").then(({ initPreviewBridge }): void => {
    initPreviewBridge();
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initializeEditorBridge);
} else {
  initializeEditorBridge();
}
