<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <form>
            <div class="card-body">
                <!-- <div class="alert alert-info shadow-sm" v-if="error_mssg">
                <h4>{{error_mssg}}</h4>
              </div> -->
                <div class="row">
                    <div class="col-md-8 my-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session Term</span>
                            </div>
                            <select class="form-control custom-select" v-model="filters.session_term_id">
                                <option value="">--select--</option>
                                <option v-for="item in session_term" :key="item.id" :value="item.id">
                                    {{ item.session_name }} {{ item.term_name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 my-3">
                        <button type="button" class="btn btn-primary btn-block btn-md" @click="migrateStudent()">
                            Migrate
                        </button>
                    </div>
                </div>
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
    props: [""],
    data() {
        return {
            filters: {
                session_term_id:"",
            },
           
            loading: false,
            session_term:{},
        };
    },
    methods: {
        getSessionTerm() {            
            let url = this.route("api.get_active_session_terms");
            axios.get(url)
                .then((res) => {
                this.session_term = res.data.data;
                let sessTerm = res.data.data.find((el) => el.status == "active");
                this.filters.session_term_id = sessTerm.id;
                })
                .catch((err) => {
                    this.$swal("Error", "Error", "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        migrateStudent() {
            this.loading = true;
            let url = this.route("core.users.students.migrate_students");
            axios
                .post(url, this.filters)
                .then((res) => {
                    this.loading = false;
                    toastr.success(res.data.message);
                    this.$emit("student_migrated");
                    this.closeMe();
                })
                .catch((err) => {
                    this.loading = false;
                    toastr.error('error in migration');
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        closeMe() {
            this.my_modal.hide("add-student");
        },
    },
    mounted() {
        this.getSessionTerm()
        
    },
};
</script>