import java.util.*;
class DemoCollection{
    public static void main(String[] args) {
        ArrayList<String> list=new ArrayList<String>();
        list.add("Ravi");
        list.add("vijay");
        list.add("Ravi");
        list.add("Ajay");
        Iterator itr=list.iterator();
         while(itr.hasNext()){
            System.out.println(itr.next());
         }

    }
}