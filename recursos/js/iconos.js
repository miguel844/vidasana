import {
    createIcons,
    MonitorActivity,
    Users,
    User,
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
            User,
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