<template>
	<div>
	  <div class="row">
		<div class="col-12">
		  <div v-if="url" class="text-center mb-3">
			<img
			  :src="url"
			  alt="Selected Image"
			  class="img-fluid rounded"
			  style="max-width: 150px; height: auto;"
			/>
		  </div>

		  <div class="input-group mb-3">
			<div class="input-group-prepend">
			  <span class="input-group-text" id="inputGroupFileAddon01">
				{{ formTitle }}
			  </span>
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
			  <label class="custom-file-label" for="inputGroupFile01">
				{{ fileName }}
			  </label>
			</div>
		  </div>
		</div>
	  </div>
	</div>
  </template>

  <script>
  export default {
	data() {
	  return {
		url: null,
		fileName: "Select an image...",
	  };
	},
	props: {
	  formTitle: String,
	  imgType: String,
	},
	methods: {
	  onFileChange(e) {
		const file = e.target.files[0];
		if (file) {
		  this.url = URL.createObjectURL(file);
		  this.fileName = file.name;

		  let reader = new FileReader();
		  reader.onloadend = () => {
			this.$emit("imgData", reader.result);
		  };
		  reader.readAsDataURL(file);
		}
	  },
	},
  };
  </script>
