// CustomEditor.js
import { ImageResize } from '@ckeditor/ckeditor5-image';

export default class CustomEditor extends ClassicEditor {}
CustomEditor.builtinPlugins = [
  ...ClassicEditor.builtinPlugins,
  ImageResize
];

// (необязательно) дефолтная конфигурация
CustomEditor.defaultConfig = {
  image: {
    // Включаем ручки для перетаскивания (drag handles) + пункты ресайза в тулбаре
    toolbar: [
      'resizeImage:25',
      'resizeImage:50',
      'resizeImage:75',
      'resizeImage:original',
      '|',
      'imageStyle:alignLeft',
      'imageStyle:full',
      'imageStyle:alignRight',
      'imageTextAlternative'
    ],
    resizeOptions: [
      { name: 'resizeImage:25', value: '25' },
      { name: 'resizeImage:50', value: '50' },
      { name: 'resizeImage:75', value: '75' },
      { name: 'resizeImage:original', value: null }
    ],
    resizeUnit: '%' // или 'px', если удобнее фиксированная ширина
  }
};
