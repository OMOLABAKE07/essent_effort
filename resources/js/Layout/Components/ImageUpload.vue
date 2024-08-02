<template>
  <div>
    <b-row>
      <b-col md="12">
        <!-- HTML block to preview the image -->
        <div
          id="preview"
          style="display: flex; justify-content: center; align-items: center"
          class="mb-3"
        >
          <img v-if="url" :src="url" style="max-width: 70%; max-height: 70%" />
          <img
            v-else-if="prev_img"
            :src="prev_img + '?timestamp=' + Date.now()"
          />
          <img
            v-else
            :src="
              type == 'file'
                ? 'https://www.computerhope.com/jargon/j/jpeg.png'
                : 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
            "
            :style="computedImgStyle"
          />
        </div>

        <!-- Ipiut field to get the image -->
        <div class="input-group mb-3">
          <div class="input-group-prepend">
            <span class="input-group-text" id="inputGroupFileAddon01">{{
              formTitle
            }}</span>
          </div>
          <div class="custom-file">
            <input
              type="file"
              class="custom-file-input"
              id="inputGroupFile01"
              aria-describedby="inputGroupFileAddon01"
              @change="onFileChange"
              :accept="imgType"
            />
            <label class="custom-file-label" for="inputGroupFile01">{{
              fileName
            }}</label>
          </div>
        </div>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  components: {},

  data() {
    return {
      /////component data
      url: null,
      fileName: "Select an image...",
      imgValue: null,
    };
  },

  /////component props to be decleared by the parent component
  props: {
    formTitle: String,
    imgType: String,
    prev_img: String,
    field_required: String,
    type: String,
    imgStyle: {
      type: Object,
      default: () => ({}), // Default to an empty object if not provided
    },
  },

  methods: {
    ////////function to convert image to base64, show preview image, show image name
    onFileChange(e) {
      const file = e.target.files[0];
      //////variable to preview image (image local url)
      this.url = URL.createObjectURL(file);
      //////variable to show mage name
      this.fileName = file.name;

      /////function to convert to base64
      let reader = new FileReader();
      reader.onloadend = (e) => {
        let photo = e.target;
        this.imgValue = photo.result;
        ////////an event is created and you can listen to this event in any component to get base64 value
        this.$emit(
          "imgData",
          photo.result ??
            "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848"
        );
      };
      reader.readAsDataURL(file);
    },
  },
  computed: {
    computedImgStyle() {
      return {
        maxWidth: "70%",
        maxHeight: "70%",
        ...this.imgStyle, // Merge default styles with provided styles
      };
    },
  },
};
</script>
