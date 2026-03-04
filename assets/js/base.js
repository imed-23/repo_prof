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
const name = 'John Doe'; // String
const age = 25; // Number
const isAdmin = true; // Boolean
const hobbies = ['Sport', 'Reading']; // Array
const person = {
    name: 'John Doe',
    age: 25,
    isAdmin: true,
    address: {
        street: '123 Main St',
    },
}; // Object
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

// Operators
console.log('10' + 1); // 101
console.log('10' - 1); // 9

// Conditions
if (age >= 18) {
    console.log('You are old enough to vote');
} else if (age >= 16) {
    console.log('You are old enough to register');
} else {
    console.log('You are too young to vote');
}

age >= 18 ? console.log('You are old enough to vote') : console.log('You are too young to vote');

if (age === 18) console.log('You are 18 years old');
if (age === '18') console.log('You are 18 years old');

// Loops
for (let i = 0; i < 10; i++) {
    console.log(i);
}

// while (age < 18) {
//     console.log('You are too young to vote');
// }

