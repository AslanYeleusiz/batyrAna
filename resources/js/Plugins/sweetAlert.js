import { useSweetAlert } from '@/Composables/useSweetAlert';

export default {
    install(app) {
        // Делаем composable доступным глобально
        app.config.globalProperties.$swal = useSweetAlert();
        
        // Предоставляем через provide/inject
        app.provide('swal', useSweetAlert());
    }
};
