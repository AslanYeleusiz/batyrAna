import Swal from 'sweetalert2';
import { usePage } from '@inertiajs/vue3';
import { watch } from 'vue';

export function useSweetAlert() {
    const page = usePage();

    // Хабарлама көрсету функциясы
    const showAlert = (type, title, text = null, options = {}) => {
        const config = {
            title,
            text,
            icon: type,
            confirmButtonText: 'ОК', // Қазақша: 'ОК'
            timer: type === 'success' ? 3000 : undefined,
            timerProgressBar: type === 'success',
            ...options
        };
        return Swal.fire(config);
    };

    // Әрекетті растау функциясы
    const confirmAction = (title = 'Сіз сенімдісіз бе?', text = null, options = {}) => {
        const config = {
            title,
            text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Иә, жою!',
            cancelButtonText: 'Болдырмау',
            ...options
        };
        return Swal.fire(config);
    };

    // Автоматическая проверка flash-сообщений
    const checkFlashMessages = () => {
        const props = page.props;

        // Проверяем, что props существует
        if (!props) return;

        // Проверяем различные типы сообщений
        if (props.success) {
            showAlert('success', 'Сәтті!', props.success);
        }

        if (props.error) {
            showAlert('error', 'Қате!', props.error);
        }

        if (props.errors) {
            // Перебрать первый уровень ошибок
            for (const [field, messages] of Object.entries(props.errors)) {
                showAlert('error', 'Қате!', messages);
            }
        }

        if (props.warning) {
            showAlert('warning', 'Ескерту!', props.warning);
        }

        if (props.info) {
            showAlert('info', 'Ақпарат', props.info);
        }

        // Проверяем flash-сообщения (Laravel flash)
        if (props.flash) {
            if (props.flash.success) {
                showAlert('success', 'Сәтті!', props.flash.success);
            }

            if (props.flash.error) {
                showAlert('error', 'Қате!', props.flash.error);
            }

            if (props.flash.warning) {
                showAlert('warning', 'Ескерту!', props.flash.warning);
            }

            if (props.flash.info) {
                showAlert('info', 'Ақпарат', props.flash.info);
            }
        }
    };

    // Автоматически проверяем при изменении props
    watch(() => page.props, (newProps) => {
        if (newProps) {
            checkFlashMessages();
        }
    }, { immediate: false, deep: true });

    // Проверяем flash-сообщения при первой загрузке, но только если props уже доступны
    if (page.props) {
        checkFlashMessages();
    }

    return {
        showAlert,
        confirmAction,
        checkFlashMessages,
        // Короткие методы для удобства
        success: (title, text) => showAlert('success', title, text),
        error: (title, text) => showAlert('error', title, text),
        warning: (title, text) => showAlert('warning', title, text),
        info: (title, text) => showAlert('info', title, text),
    };
}
