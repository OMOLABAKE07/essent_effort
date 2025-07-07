<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="Submit">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 my-3">
                        <label for="academic_ability" class="form-label">Academic Ability</label>
                        <textarea id="academic_ability" v-model="form.academic_ability" class="form-control" rows="3"
                            maxlength="41" placeholder="Enter academic ability (max 41 characters)"
                            @input="trimInput('academic_ability')"></textarea>
                        <small class="form-text text-muted">
                            {{ form.academic_ability.length }}/41 characters
                        </small>
                    </div>
                    <div class="col-md-6 my-3">
                        <label for="conduct" class="form-label">Conduct</label>
                        <textarea id="conduct" v-model="form.conduct" class="form-control" rows="3" maxlength="41"
                            placeholder="Enter conduct (max 41 characters)" @input="trimInput('conduct')"></textarea>
                        <small class="form-text text-muted">
                            {{ form.conduct.length }}/41 characters
                        </small>
                    </div>

                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="submit" class="btn btn-primary btn-sm" @click="submitComment">
                    Submit
                </button>
            </div>
        </form>
    </div>
</template>

<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";

export default {
    components: {
        VueMask,
        ImageUpload,
        VueElementLoading,
        "v-select": vSelect,
    },
    props: ["data", "my_modal"],
    data() {
        return {
            form: {
                academic_ability: '',
                conduct: '',
            },

            loading: false,
        };
    },
    methods: {
        trimInput(field) {
            if (this.form[field].length > 41) {
                this.form[field] = this.form[field].substring(0, 41);
            }
        },

        submitComment() {
            this.loading = true;
            axios
                .post(route('learners_enrollment.technical.spa.add_comment', { id: this.data.id, reg_id: this.data.reg_id, school_id: this.data.school_id }), this.form)
                .then((response) => {
                    this.loading = false;
                    this.closeMe()
                    this.$emit("updated_comment");
                    toastr.success(response.data.message);
                })
                .catch((error) => {
                    this.loading = false;
                    if (error.response && error.response.status === 422) {
                        toastr.error('Validation errors: ' + JSON.stringify(error.response.data.errors));
                    } else {
                        toastr.error('Failed to submit form. Please try again.');
                    }
                    console.error('Error submitting form:', error);
                });
        },

        fetchComment() {
            this.loading = true;
            axios
                .get(route('learners_enrollment.technical.spa.get_comment', { id: this.data }), {
                    params: { school_id: this.data.school_id },
                })
                .then((response) => {
                    this.loading = false;
                    if (response.data.success) {
                        this.form.academic_ability = response.data.data.academic_ability || '';
                        this.form.conduct = response.data.data.conduct || '';
                    } else {
                        this.form.academic_ability = '';
                        this.form.conduct = '';
                    }
                })
                .catch((error) => {
                    this.loading = false;
                    toastr.error('Failed to fetch comment. Please try again.');
                    console.error('Error fetching comment:', error);
                });
        },

        closeMe() {
            this.my_modal.hide("add-comment");
        },


    },
    mounted() {
            this.fetchComment();
    },
};
</script>

<style scoped>
.form-label {
    font-weight: bold;
}

.form-control {
    width: 100%;
}

.form-text {
    font-size: 0.8rem;
}
</style>