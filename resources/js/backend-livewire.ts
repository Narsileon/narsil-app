import registerLiveEditor from "@narsil-cms/alpine/live-editor/live-editor-root";
import registerAlpineComponents from "@narsil-ui/alpine/register-components";
import registerAlpineStores from "@narsil-ui/alpine/register-stores";
import { Alpine, Livewire } from "../../vendor/livewire/livewire/dist/livewire.esm.js";

registerAlpineStores(Alpine);
registerAlpineComponents(Alpine);
registerLiveEditor(Alpine);

Livewire.start();
