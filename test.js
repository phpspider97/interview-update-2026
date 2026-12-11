const promise = new Promise((resolve, reject) => {
    resolve("Step 1 completed");
});

promise
    .then((result) => {
        console.log(result);
        return "Step 2 completed";
    })
    .then((result) => {
        console.log(result);
        return "Step 3 completed";
    })
    .then((result) => {
        console.log(result);
    })
    .catch((error) => {
        console.log(error);
    });