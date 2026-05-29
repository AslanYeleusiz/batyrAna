<template>
  <div ref="editor"></div>
</template>

<script>
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

export default {
  props: {
    modelValue: {
      type: String,
      default: ''
    }
  },
  emits: ['update:modelValue'],
  data() {
    return {
      editor: null
    };
  },
  mounted() {
    var baseUrl = window.location.origin
    var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    ClassicEditor
      .create(this.$refs.editor, {
        ckfinder: {
          uploadUrl: baseUrl + '/ckeditor/upload-image',
          withCredentials: true,
          headers: {
            'X-CSRF-TOKEN': token,
          }
        },
      })
      .then(editor => {
        this.editor = editor;
        editor.setData(this.modelValue);
        editor.model.document.on('change:data', () => {
          this.$emit('update:modelValue', editor.getData());
        });
      })
      .catch(error => {
        console.error(error);
      });
  },
};
</script>