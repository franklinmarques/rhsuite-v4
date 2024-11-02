import flatpickr from 'flatpickr';
import {Portuguese} from 'flatpickr/dist/l10n/pt';

import confirmDatePlugin from "flatpickr/dist/plugins/confirmDate/confirmDate";
import weekSelectPlugin from "flatpickr/dist/plugins/weekSelect/weekSelect";
import rangePlugin from "flatpickr/dist/plugins/rangePlugin";
import minMaxTimePlugin from "flatpickr/dist/plugins/minMaxTimePlugin";
import monthSelectPlugin from "flatpickr/dist/plugins/monthSelect";

flatpickr.localize(Portuguese);
window.flatpickr = flatpickr;

window.confirmDatePlugin = confirmDatePlugin;
window.weekSelectPlugin = weekSelectPlugin;
window.rangePlugin = rangePlugin;
window.minMaxTimePlugin = minMaxTimePlugin;
window.monthSelectPlugin = monthSelectPlugin;
