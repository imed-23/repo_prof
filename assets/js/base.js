// Variables
var variable = 18; // A proscrire
let variableLet = 18;
const constante = 18;

// Fonctions
console.log(add(1, 2));

function add (a, b) {
    return a + b;
}

const add2 = function (a, b) {
    return a + b;
};

console.log(add2(1, 2));

const add3 = (a, b) => {
    return a + b;
};

const add4 = (a, b) => a + b;

// Types
const name = 'John Doe';
const age = 25;
const isAdmin = true;
const hobbies = ['Sport', 'Reading'];
const person = {
    name: 'John Doe',
    age: 25,
    isAdmin: true,
    address: {
        street: '123 Main St',
    },
};
console.log(person.age);
console.log(person.address.street);

const person2 = { ...person, address: null };
console.log(person2.address?.street);

const users = ['Naruto', 'Sasuke', 'Sakura'];
// const users2 = users;
//const users2 = [].concat(users);
const users2 = [...users];
users2[0] = 'Uchiha';
console.log(users);
