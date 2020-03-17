import axios from "axios";

const apiClient = axios.create({
    baseURL: process.env.NODE_ENV
        ? "http://localhost/bruktn/public/"
        : "http://localhost/bruktn/public/",
    withCredentials: false,
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json"
    }
});

export default {
    getRandomCd() {
        return apiClient.get("randomCD");
    },
    getCds() {
        return apiClient.get("getCDs");
    },
    getCd(id) {
        console.log("Ran GETCD");
        return apiClient.get("getCD/" + id);
    },
    fetchScans(id) {
        return apiClient.get("api/fetchScans");
    },
    fetchAllScans(id) {
        return apiClient.get("api/fetchAllScans");
    },
    getEvents() {
        return apiClient.get("https://jsonplaceholder.typicode.com/posts");
    },
    getEvent(id) {
        return apiClient.get(
            "https://jsonplaceholder.typicode.com/posts/" + id
        );
    }
};
