import { library, config } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

import { faArrowLeft, faCopy, faEdit, faSave, faTrashAlt } from "@fortawesome/free-solid-svg-icons";

config.autoAddCss = true;

library.add(
    faArrowLeft,
    faSave,
    faCopy,
    faEdit,
    faTrashAlt
);

export { FontAwesomeIcon };