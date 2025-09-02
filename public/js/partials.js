// Hover effect on sidebar icons
document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('.menu-item-hover');
    menuItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            item.querySelector('svg').classList.add('text-indigo-800');
        });
        item.addEventListener('mouseleave', () => {
            item.querySelector('svg').classList.remove('text-indigo-800');
        });
    });
});
