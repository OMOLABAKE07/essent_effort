<template>
    <div>
        <b-row>
            <b-col md="12">
                <h5 class="mb-2"> {{currentRecordedClass.topic}} Content</h5>
                <VueElementLoading
                    :active="Loading"
                    spinner="line-scale"
                    color="var(--primary)"
                />
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span
                            class="input-group-text"
                            id="inputGroupFileAddon01"
                            >Video Document</span
                        >
                    </div>
                    <div class="custom-file">
                        <input
                            type="file"
                            class="custom-file-input"
                            id="inputGroupFile01"
                            aria-describedby="inputGroupFileAddon01"
                            @change="onFileChange($event)"
                            :accept="'video/mp4,video/x-m4v,video/*'"
                        />
                        <label
                            class="custom-file-label"
                            for="inputGroupFile01"
                        >{{fileNameVideo}}</label>
                    </div>
                </div>
                <center>
                    <h3><b>OR</b></h3>
                </center>
                <div class="mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span
                                class="input-group-text"
                                id="inputGroupFileAddon01"
                                >Video Link</span
                            >
                        </div>
                        <input
                            type="text"
                            class="form-control"
                            v-model="url"
                            name="name"
                            @change="validateYoutubeLinks"
                        />
                    </div>
                    <p style="margin-top: 1px !important" v-if="message" class="text-danger">{{ message }}</p>
                </div>

                <div class="col-md-12 mb-3">
                    <b-button
                        variant="primary"
                        type="submit"
                        class="float-right"
                        @click="addContent"
                        :disabled="message != ''"
                        >Add</b-button
                    >
                    <button
                        type="button"
                        class="mr-2 btn btn-link btn-sm float-right"
                        @click="closeMe"
                    >
                        Cancel
                    </button>
                </div>
            </b-col>
        </b-row>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";

export default {
    components: {
        VueElementLoading,
    },
    data() {
        return {
            /////component data
            videoData: "",
            textData: "",
            fileNameVideo: "Select a File...", //  default name for the file to be displayed inside the input field
            fileNameText: "Select a File...", //  default name for the file to be displayed inside the input field
            Loading: false,
            url: "",
            message: ''
        };
    },

    /////component props to be decleared by the parent component
    props: {
        my_modal: Object,
        currentRecordedClass: Object,
    },

    methods: {
        ////////function to convert file to base64, show file preview and show file name
        onFileChange(e, type) {
            const file = e.target.files[0];
            this.fileNameVideo = file.name;

            /////function to convert to base64
            let reader = new FileReader();
            reader.onloadend = (e) => {
                let file = e.target;
                this.videoData = file.result;
            };
            reader.readAsDataURL(file);
        },
        validateYoutubeLinks() {
            this.message = ''
            var youtubeUrlPattern = /^https?:\/\/(?:www\.)?youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/;
            var textareaInput = this.url;
            
            // Check if the input value matches the YouTube URL pattern
            if (youtubeUrlPattern.test(textareaInput)) {
                // Input is a valid YouTube link
                return true;
            } else {
                // Input is not a valid YouTube link
                this.message = "Please enter a valid YouTube link";
                return false
            }
        },
        addContent() {
            if (this.videoData != "" || this.url != "") {
                this.Loading = true;
                let formData = {
                    videoData: this.videoData,
                    textData: this.textData,
                    ssi: this.currentRecordedClass.ssid,
                    sowi: this.currentRecordedClass.sowid,
                    url: this.url,
                    schoolId: this.$page.props.auth.school.id
                };

                console.log(formData);
                axios
                    .post("/digital_class/recorded_class/add_content", formData)
                    .then(({ data }) => {
                        this.Loading = false;
                        toastr["success"]("Content added successfully","Success");
                        this.$emit("contentAdded");
                        this.closeMe();
                    })
                    .catch((err) => {
                        this.Loading = false;
                        this.$swal("Error", "An error occured. Please, try again", "error");
                    });
            } else {
                this.$swal(
                    "Info",
                    "Add a Video document or Video Link",
                    "info"
                );
            }
        },
        closeMe() {
            this.my_modal.hide("add-content");
        },
    },
};
</script>
