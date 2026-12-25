import {
    createIcons,
    MonitorActivity,
    Users,
    Stethoscope,
    CalendarDays,
    BookOpenText,
    Apple,
    LogOut,
    Sun,
    Moon
} from 'lucide';

export function inicializarIconos() {
    createIcons({
        icons: {
            MonitorActivity,
            Users,
            Stethoscope,
            CalendarDays,
            BookOpenText,
            Apple,
            LogOut,
            Sun,
            Moon
        }
    });
}