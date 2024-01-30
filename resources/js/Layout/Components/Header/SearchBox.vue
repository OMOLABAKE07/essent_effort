<template>
    <div>
        <div class="search-wrapper" v-bind:class="{ active: searchOpen }">
            <div class="input-holder">
                <input type="text" class="search-input" placeholder="Type to search" v-model="filter.user" @keyup="searchUser"/>
                <button class="search-icon" v-on:click="searchOpen = !searchOpen"><span/></button>
            </div>
            <button class="close" v-on:click="searchOpen = !searchOpen"/>
        </div>
        <div class="panel-footer bg-light" v-if="users.length" style="position:absolute; z-index:1000;left: 40%;top: 90%; width: 38%;">
              <ul class="list-group">
                  <li v-for="user in users" :key="user.id" class="list-group-item" id="hover" @click="setCurrUser(user)">
                    <img :src="user.image" alt="" class="mr-2" style="height:10%; width:10%; border-radius:50%;"> {{user.fullname + '  '+ ' - '+'  ' + '('+ user.userid + ')'}}
                  </li>
              </ul>
        </div>
    </div>
</template>

<script>
    export default {
        data() {
            return {
                searchOpen: false,
                search: false,
                users: [],
                filter: {},
            }
        },
        methods : {
           
            setCurrUser(user){
                this.users = [];
                this.filter.user = ''
                this.$inertia.visit('/profile/'+user.id);
            },
            searchUser(){
        
                if(this.filter.user == ''){
                this.users = [];
                }else{

                let uri = route("core.users.search_user");
                axios
                    .post(uri, { filters: this.filter })
                    .then((res) => {
                        this.users = res.data.data;
                        this.users.forEach(user => {
                            if(user.mname == null){
                                Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                            }     else{
                                Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                            }           
                        });    
                    })
                    .catch((err) => {
                        toastr.error("error Searching Reord", "error");
                    })
                    this.users = [];
                }
            
            },
    }
}
</script>

