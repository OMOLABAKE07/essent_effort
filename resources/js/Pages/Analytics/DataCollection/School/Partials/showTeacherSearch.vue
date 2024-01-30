<template>

    <div class="card-body">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="row" v-if="users.length !=''">

            <div class="col-md-12 col-12 panel-footer scroll-area-xl">


                <ul class="list-group">
                    <li v-for="user in users" :key="user.id" class="list-group-item " id="hover" style="cursor:pointer"
                        @click="setCurrUser(user)">
                        <img :src="user.image" alt="" class="mr-2" style="height:10%; width:10%; border-radius:50%;">
                        {{user.fullname + ' '+ ' - '+' ' + '('+ user.userid + ')' }}<br>{{'('+ user.school_name + ')' +
                        ' - '+' ' + '('+ user.lganame + ')' }}


                    </li>
                </ul>
            </div>
        </div>

        <div class="row" v-else-if="users.length == ''">
            <div class="col-md-12 col-12 badge badge-dark text-center p-3">
                No User Record Found
            </div>

        </div>
        <div class="d-block text-right mt-3">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
                Close
            </button>
        </div>

    </div>
</template>

<script>
import VueElementLoading from 'vue-element-loading'
import VueMask from 'v-mask'
import toastr from 'toastr'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";


export default {
    props: {
        my_modal: Object,
        searchResult: Array,
        searchFilter: Object,
        searchType: Number,
        user_data: String,
    },
    // props:[
    //     'my_modal','searchResult','searchFilter','searchType'
    // ],
    components: {
        VueMask,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
    },
    data() {
        return {
            loading: false,
            users: '',

        }
    },

    methods: {
        closeMe() {
            this.$page.errors = {}
            this.my_modal.hide('show_teachers_search')

        },

        searchUser(id) {
            if (this.searchFilter == '') {
            } else {

                if (id == 4) {
                    this.loading = true;
                    this.$bvModal.show('show_student_search');

                } else if (id == 3) {
                    this.loading = true;
                    this.$bvModal.show('show_teachers_search');
                }

                // this.loading = true;
                let uri = route("core.users.search_user_in_school");
                axios
                    .post(uri, { filters: this.searchFilter, usertype: id, sch_id:this.user_data })
                    .then((res) => {
                        this.users = res.data.data;
                        this.users.forEach(user => {
                            if (user.mname == null) {
                                Object.assign(user, { fullname: user.lname + '  ' + user.fname });
                            } else {
                                Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname });
                            }
                        });
                        this.loading = false;
                    })
                    .catch((err) => {

                        toastr.error("error Searching Record", "error");
                        this.loading = false;
                    })

                    .finally(() => {
                        this.loading = false;


                    });
                this.users = [];
            }

        },

        setCurrUser(user) {
            this.loading = true;
            this.$inertia.visit('/profile/' + user.id);
        },
    },



    created() {
        this.searchUser(this.searchType);
    },

    mounted() {
    },
}
</script>

<style>
.none {
    display: none !important;
}

.modal-body {
    max-height: 80vh;
    overflow-y: auto;
}
</style>
